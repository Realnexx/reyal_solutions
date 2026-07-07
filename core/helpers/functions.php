<?php
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../models/setting_model.php';

/**
 * Sanitize input data
 * 
 * @param string $input The input to sanitize
 * @param string $type The type of input ('string', 'int', 'email', 'url', 'html')
 * @return mixed The sanitized input
 */
function sanitizeInput($input, $type = 'string') {
    if ($input === null) {
        return null;
    }
    
    switch ($type) {
        case 'int':
            return (int) $input;
        case 'email':
            return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
        case 'url':
            return filter_var(trim($input), FILTER_SANITIZE_URL);
        case 'html':
            return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        case 'string':
        default:
            // Remove tags, encode special characters, and trim whitespace
            return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Sanitize an array of inputs
 * 
 * @param array $inputs The array of inputs to sanitize
 * @param array $rules The sanitization rules for each field
 * @return array The sanitized inputs
 */
function sanitizeInputs($inputs, $rules = []) {
    $sanitized = [];
    foreach ($inputs as $key => $value) {
        $type = isset($rules[$key]) ? $rules[$key] : 'string';
        $sanitized[$key] = sanitizeInput($value, $type);
    }
    return $sanitized;
}

// Helper functions

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function isActiveLink($pageName) {
    return basename($_SERVER['PHP_SELF']) === $pageName ? 'active' : '';
}

/**
 * Log an audit action to the database
 * 
 * @param int $user_id ID of the user performing the action
 * @param string $action The action performed (e.g. 'create', 'update', 'delete')
 * @param string $entity The entity being affected (e.g. 'users', 'roles')
 * @param int $entity_id The ID of the entity affected
 * @param string $details JSON or text details about the action
 */
function addAuditLog($user_id, $action, $entity, $entity_id, $details = '') {
    $conn = getDBConnection();
    
    // Validate that actor user exists in DB to avoid FK constraint violation
    // actor_user_id references users(id) — user ID 10 might not exist
    if (is_numeric($user_id) && $user_id > 0) {
        $chk = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
        $chkId = (string)(int)$user_id;
        $chk->bind_param("s", $chkId);
        $chk->execute();
        $chkRes = $chk->get_result();
        $actor_id = ($chkRes && $chkRes->num_rows > 0) ? (int)$chkId : null;
        $chk->close();
    } else {
        $actor_id = null;
    }
    $entity_id = (is_numeric($entity_id) && $entity_id > 0) ? (int)$entity_id : null;
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $meta = json_encode([]);
    
    $stmt = $conn->prepare("INSERT INTO audit_logs (actor_user_id, action, entity_type, entity_id, summary, meta, ip_address, user_agent, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("ississss", $actor_id, $action, $entity, $entity_id, $details, $meta, $ip_address, $user_agent);
        if (!$stmt->execute()) {
            error_log("Audit Log Execute Error: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("Audit Log Prepare Error: " . $conn->error);
    }
    
    $conn->close();
}

/**
 * Get a system setting value by key
 */
function getSetting($key, $default = '') {
    return getSystemSetting($key, $default);
}

/**
 * Check if the current user (or specific role) has a requested permission.
 * 
 * @param string $permissionSlug The individual permission slug (e.g. 'user.view')
 * @param int|null $roleId Override the role ID (defaults to $_SESSION['role_id'])
 * @return bool True if permitted, false otherwise
 */
function hasPermission($permissionSlug, $roleId = null) {
    if ($roleId === null) {
        if (!isset($_SESSION['role_id'])) {
            // Self-heal: If session role_id is missing but user is logged in, fetch from DB
            if (isset($_SESSION['user_id'])) {
                $healConn = getDBConnection();
                $healStmt = $healConn->prepare("SELECT role_id FROM users WHERE id = ?");
                $healStmt->bind_param("i", $_SESSION['user_id']);
                $healStmt->execute();
                $healRes = $healStmt->get_result();
                if ($healRes && $healRes->num_rows > 0) {
                    $_SESSION['role_id'] = $healRes->fetch_assoc()['role_id'];
                }
                $healStmt->close();
                $healConn->close();
            }
            
            // Re-verify after healing attempt
            if (!isset($_SESSION['role_id'])) return false;
        }
        $roleId = $_SESSION['role_id'];
    }

    $conn = getDBConnection();
    
    // First, verify the permission actually exists and get its ID
    $slugStmt = $conn->prepare("SELECT id FROM permissions WHERE slug = ? AND status = 'active' AND is_deleted = 0 LIMIT 1");
    if (!$slugStmt) return false;
    
    $slugStmt->bind_param("s", $permissionSlug);
    $slugStmt->execute();
    $res = $slugStmt->get_result();
    
    if ($res && $res->num_rows > 0) {
        $permissionId = $res->fetch_assoc()['id'];
        $slugStmt->close();
        
        // Now check if the role is mapped to this permission_id
        $permStmt = $conn->prepare("SELECT 1 FROM role_permissions WHERE role_id = ? AND permission_id = ? LIMIT 1");
        if ($permStmt) {
            $permStmt->bind_param("ii", $roleId, $permissionId);
            $permStmt->execute();
            $permRes = $permStmt->get_result();
            $hasAccess = ($permRes && $permRes->num_rows > 0);
            $permStmt->close();
            $conn->close();
            return $hasAccess;
        }
    } else {
        $slugStmt->close();
    }
    
    $conn->close();
    return false;
}
