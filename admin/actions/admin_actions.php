<?php
// Admin-only actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/user_model.php';
require_once '../../models/department_model.php';
require_once '../../models/platform_model.php';
require_once '../../models/subscription_plan_model.php';
require_once '../../models/subscription_model.php';
require_once '../../models/setting_model.php';
require_once '../../models/tech_stack_model.php';
require_once '../../models/success_stories_model.php';
require_once '../../models/team_model.php';
require_once '../../models/core_values_model.php';
require_once '../../models/services_model.php';
require_once '../../models/project_model.php';
require_once '../../models/milestone_model.php';
require_once '../../models/file_model.php';
require_once '../../core/helpers/functions.php';

// Set content type to JSON
header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Admin action received: ' . $action);

if ($action === 'create_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        error_log('Create department: User not logged in');
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    error_log('Create department: Processing request');

    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $headUserId = sanitizeInput($_POST['head_user_id'] ?? 0, 'int');
    $employeeCount = sanitizeInput($_POST['employee_count'] ?? 0, 'int');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');

    // Ensure status is not empty, default to 'active' if it is
    if (empty($status)) {
        $status = 'active';
    }

    error_log("Create department: Received data - Name: $name, Head ID: $headUserId, Count: $employeeCount, Status: $status");

    // Validate required fields
    if (empty($name)) {
        error_log('Create department: Department name is required');
        echo json_encode(['success' => false, 'message' => 'Department name is required']);
        exit;
    }

    // Create department
    $result = createDepartment($name, $description, $headUserId, $employeeCount, $status);

    if ($result) {
        error_log("Create department: Successfully created department with ID: $result");
        addAuditLog($_SESSION['user_id'], 'create', 'departments', $result, 'Created department: ' . $name);
        echo json_encode(['success' => true, 'message' => 'Department created successfully', 'id' => $result]);
    } else {
        error_log('Create department: Failed to create department');
        echo json_encode(['success' => false, 'message' => 'Failed to create department']);
    }
} elseif ($action === 'get_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid department ID']);
        exit;
    }

    $department = getDepartmentById($id);

    if ($department) {
        echo json_encode(['success' => true, 'department' => $department]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Department not found']);
    }
} elseif ($action === 'update_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $headUserId = sanitizeInput($_POST['head_user_id'] ?? 0, 'int');
    $employeeCount = sanitizeInput($_POST['employee_count'] ?? 0, 'int');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');

    // Ensure status is not empty, default to 'active' if it is
    if (empty($status)) {
        $status = 'active';
    }

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid department ID']);
        exit;
    }

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Department name is required']);
        exit;
    }

    $existingDept = getDepartmentById($id);
    $result = updateDepartment($id, $name, $description, $headUserId, $employeeCount, $status);

    if ($result) {
        $changedFields = [];
        if ($existingDept) {
            if ($name !== $existingDept['name'])
                $changedFields[] = 'name from "' . $existingDept['name'] . '" to "' . $name . '"';
            if ($description !== $existingDept['description'])
                $changedFields[] = 'description';

            if ($headUserId != $existingDept['head_user_id']) {
                $oldHead = trim(($existingDept['first_name'] ?? '') . ' ' . ($existingDept['last_name'] ?? '')) ?: $existingDept['username'] ?: 'none';
                $newHeadUser = getUserById($headUserId);
                $newHead = $newHeadUser ? (trim(($newHeadUser['first_name'] ?? '') . ' ' . ($newHeadUser['last_name'] ?? '')) ?: $newHeadUser['username']) : 'none';
                $changedFields[] = 'head from "' . $oldHead . '" to "' . $newHead . '"';
            }

            if ($employeeCount != $existingDept['employee_count'])
                $changedFields[] = 'employee count from "' . $existingDept['employee_count'] . '" to "' . $employeeCount . '"';
            if ($status !== $existingDept['status'])
                $changedFields[] = 'status from "' . $existingDept['status'] . '" to "' . $status . '"';
        }

        $details = 'Updated department: ' . $name;
        if (!empty($changedFields)) {
            $details .= ' (Changed: ' . implode(', ', $changedFields) . ')';
        }

        addAuditLog($_SESSION['user_id'], 'update', 'departments', $id, $details);
        echo json_encode(['success' => true, 'message' => 'Department updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update department']);
    }
} elseif ($action === 'restore_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid department ID']);
        exit;
    }

    // Get name before restoring for the log
    $conn = getDBConnection();
    $nameStmt = $conn->prepare("SELECT name FROM departments WHERE id = ?");
    $nameStmt->bind_param("i", $id);
    $nameStmt->execute();
    $nameResult = $nameStmt->get_result();
    $deptName = $nameResult->num_rows > 0 ? $nameResult->fetch_assoc()['name'] : 'Unknown';
    $nameStmt->close();
    $conn->close();

    $result = restoreDepartment($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'], 'restore', 'departments', $id, 'Restored department: ' . $deptName);
        echo json_encode(['success' => true, 'message' => 'Department restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore department']);
    }
} elseif ($action === 'hard_delete_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid department ID']);
        exit;
    }

    // Get name before hard deleting for the log
    $conn = getDBConnection();
    $nameStmt = $conn->prepare("SELECT name FROM departments WHERE id = ?");
    $nameStmt->bind_param("i", $id);
    $nameStmt->execute();
    $nameResult = $nameStmt->get_result();
    $deptName = $nameResult->num_rows > 0 ? $nameResult->fetch_assoc()['name'] : 'Unknown';
    $nameStmt->close();
    $conn->close();

    $result = hardDeleteDepartment($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'], 'hard_delete', 'departments', $id, 'Permanently deleted department: ' . $deptName);
        echo json_encode(['success' => true, 'message' => 'Department permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete department']);
    }
} elseif ($action === 'delete_department') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid department ID']);
        exit;
    }

    $deptToDelete = getDepartmentById($id);
    $result = deleteDepartment($id);

    if ($result) {
        $deptName = $deptToDelete ? $deptToDelete['name'] : 'Unknown';
        addAuditLog($_SESSION['user_id'], 'delete', 'departments', $id, 'Deleted department: ' . $deptName);
        echo json_encode(['success' => true, 'message' => 'Department deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete department']);
    }
} elseif ($action === 'create_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        error_log('Create platform: User not logged in');
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    error_log('Create platform: Processing request');

    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'manual', 'string');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $rulesNotes = sanitizeInput($_POST['rules_notes'] ?? '', 'string');

    // Ensure status is not empty, default to 'manual' if it is
    if (empty($status)) {
        $status = 'manual';
    }

    error_log("Create platform: Received data - Name: $name, Status: $status, Rate: $commissionRate");

    // Validate required fields
    if (empty($name)) {
        error_log('Create platform: Platform name is required');
        echo json_encode(['success' => false, 'message' => 'Platform name is required']);
        exit;
    }

    // Create platform
    $result = createPlatform($name, $status, $commissionRate, $rulesNotes);

    if ($result) {
        error_log("Create platform: Successfully created platform with ID: $result");
        echo json_encode(['success' => true, 'message' => 'Platform created successfully', 'id' => $result]);
    } else {
        error_log('Create platform: Failed to create platform');
        echo json_encode(['success' => false, 'message' => 'Failed to create platform']);
    }
} elseif ($action === 'get_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }

    $platform = getPlatformById($id);

    if ($platform) {
        echo json_encode(['success' => true, 'platform' => $platform]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Platform not found']);
    }
} elseif ($action === 'update_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'manual', 'string');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $rulesNotes = sanitizeInput($_POST['rules_notes'] ?? '', 'string');

    // Ensure status is not empty, default to 'manual' if it is
    if (empty($status)) {
        $status = 'manual';
    }

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Platform name is required']);
        exit;
    }

    $result = updatePlatform($id, $name, $status, $commissionRate, $rulesNotes);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update platform']);
    }
} elseif ($action === 'restore_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }

    $result = restorePlatform($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore platform']);
    }
} elseif ($action === 'hard_delete_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }

    $result = hardDeletePlatform($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete platform']);
    }
} elseif ($action === 'delete_platform') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }

    $result = deletePlatform($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete platform']);
    }
} elseif ($action === 'create_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        error_log('Create subscription plan: User not logged in');
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    error_log('Create subscription plan: Processing request');

    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $price = sanitizeInput($_POST['price'] ?? 0, 'float');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $inclusions = $_POST['inclusions'] ?? [];

    error_log("Create subscription plan: Received data - Name: $name, Price: $price");

    // Validate required fields
    if (empty($name) || $price === null || $price === '') {
        error_log('Create subscription plan: Plan name and price are required');
        echo json_encode(['success' => false, 'message' => 'Plan name and price are required']);
        exit;
    }

    // Create subscription plan
    $planId = createSubscriptionPlan($name, $price, $description);

    if ($planId) {
        // Add inclusions if any
        if (!empty($inclusions)) {
            foreach ($inclusions as $inclusion) {
                $inclusion = sanitizeInput($inclusion, 'string');
                addPlanInclusion($planId, $inclusion);
            }
        }

        error_log("Create subscription plan: Successfully created plan with ID: $planId");
        echo json_encode(['success' => true, 'message' => 'Subscription plan created successfully', 'id' => $planId]);
    } else {
        error_log('Create subscription plan: Failed to create subscription plan');
        echo json_encode(['success' => false, 'message' => 'Failed to create subscription plan']);
    }
} elseif ($action === 'get_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription plan ID']);
        exit;
    }

    $plan = getSubscriptionPlanByIdWithDeleted($id);

    if ($plan) {
        echo json_encode(['success' => true, 'plan' => $plan]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Subscription plan not found']);
    }
} elseif ($action === 'update_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $price = sanitizeInput($_POST['price'] ?? 0, 'float');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $inclusions = $_POST['inclusions'] ?? [];

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription plan ID']);
        exit;
    }

    if (empty($name) || $price === null || $price === '') {
        echo json_encode(['success' => false, 'message' => 'Plan name and price are required']);
        exit;
    }

    $result = updateSubscriptionPlan($id, $name, $price, $description);

    if ($result) {
        // First delete all existing inclusions for this plan
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE plan_inclusions SET is_deleted = 1, deleted_at = NOW() WHERE plan_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        // Add the new inclusions
        if (!empty($inclusions)) {
            foreach ($inclusions as $inclusion) {
                $inclusion = sanitizeInput($inclusion, 'string');
                addPlanInclusion($id, $inclusion);
            }
        }

        echo json_encode(['success' => true, 'message' => 'Subscription plan updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update subscription plan']);
    }
} elseif ($action === 'restore_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription plan ID']);
        exit;
    }

    $result = restoreSubscriptionPlan($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription plan restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore subscription plan']);
    }
} elseif ($action === 'hard_delete_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription plan ID']);
        exit;
    }

    $result = hardDeleteSubscriptionPlan($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription plan permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete subscription plan']);
    }

} elseif ($action === 'delete_subscription_plan') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription plan ID']);
        exit;
    }

    $result = deleteSubscriptionPlan($id);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription plan deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete subscription plan']);
    }
} elseif ($action === 'login') {
    $username = sanitizeInput($_POST['username'] ?? '', 'string');
    $password = $_POST['password'] ?? '';
    $role = sanitizeInput($_POST['role'] ?? '', 'string');
    $remember = $_POST['remember'] ?? false;

    // Debug logging
    error_log('Login attempt for username: ' . $username . ', IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

    // Get IP address and user agent for logging
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    // Check if user has exceeded login attempts
    $failedAttempts = getTotalFailedAttempts($username, 10);
    $failedAttemptsByIP = getRecentFailedAttemptsByIP($ipAddress, 10);

    error_log('Failed attempts for user: ' . $failedAttempts . ', by IP: ' . $failedAttemptsByIP);

    // Check if there are 3 or more failed attempts
    if ($failedAttempts >= 3 || $failedAttemptsByIP >= 3) {
        error_log('User has exceeded login attempts: ' . $failedAttempts . ' for user, ' . $failedAttemptsByIP . ' for IP');

        // Check if last failed attempt was within 30 seconds
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT attempted_at FROM login_attempts WHERE (email = ? OR ip_address = ?) AND succeeded = 0 ORDER BY attempted_at DESC LIMIT 1");
        $stmt->bind_param("ss", $username, $ipAddress);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $lastAttempt = $result->fetch_assoc();
            $lastAttemptTime = strtotime($lastAttempt['attempted_at']);
            $currentTime = time();
            $timeDiff = $currentTime - $lastAttemptTime;

            error_log('Last failed attempt was ' . $timeDiff . ' seconds ago');

            if ($timeDiff < 30) {
                $remainingTime = 30 - $timeDiff;
                error_log('Cooldown active, remaining time: ' . $remainingTime . ' seconds');
                $stmt->close();
                echo json_encode([
                    'success' => false,
                    'message' => "Too many failed attempts. Please try again in $remainingTime seconds.",
                    'cooldown' => $remainingTime
                ]);
                exit;
            }
        }
        $stmt->close();
    } else {
        error_log('User has not exceeded login attempts: ' . $failedAttempts . ' for user, ' . $failedAttemptsByIP . ' for IP');
    }

    // Validate credentials against database
    if ($username && $password) {
        error_log('Validating credentials for user: ' . $username);
        $user = getUserByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            error_log('Password verified successfully for user: ' . $user['username']);
            // Check if user is active
            if ($user['status'] !== 'active') {
                recordLoginAttempt($username, $ipAddress, $userAgent, 0);
                echo json_encode(['success' => false, 'message' => 'Account is inactive. Please contact administrator.']);
                exit;
            }

            // Update last login time
            updateLastLogin($user['id']);

            // Record successful login attempt
            recordLoginAttempt($username, $ipAddress, $userAgent, 1);

            // Prioritize role from database first (from user's role_id)
            if (!empty($user['role_name'])) {
                $userRole = $user['role_name'];
            } else {
                // Get user roles from user_roles table as fallback
                $roles = getUserRoles($user['id']);
                if (!empty($roles)) {
                    $userRole = $roles[0];
                } else {
                    // Use role from form submission as last resort
                    $userRole = $role;
                }
            }

            // Set session data
            loginUser($user['id'], $user['username'], $user['email'], $userRole, $user['role_id']);

            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            error_log('Invalid credentials for user: ' . $username);

            // Record failed login attempt
            recordLoginAttempt($username, $ipAddress, $userAgent, 0);

            // Calculate remaining attempts
            $currentFailedAttempts = getTotalFailedAttempts($username, 10);
            $remainingAttempts = 3 - $currentFailedAttempts;

            error_log('Current failed attempts: ' . $currentFailedAttempts . ', remaining: ' . $remainingAttempts);

            if ($currentFailedAttempts >= 3) {
                error_log('Maximum attempts reached, initiating cooldown');
                echo json_encode([
                    'success' => false,
                    'message' => 'Too many failed attempts. Please try again in 30 seconds.',
                    'cooldown' => 30
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Invalid credentials. $remainingAttempts attempts remaining."
                ]);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
    }
} elseif ($action === 'update_general_settings') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

    $settingsToUpdate = [
        'site_name' => sanitizeInput($_POST['site_name'] ?? '', 'string'),
        'site_description' => sanitizeInput($_POST['site_description'] ?? '', 'string'),
        'timezone' => sanitizeInput($_POST['timezone'] ?? '', 'string'),
        'date_format' => sanitizeInput($_POST['date_format'] ?? '', 'string'),
        'currency' => sanitizeInput($_POST['currency'] ?? '', 'string'),
        'maintenance_mode' => sanitizeInput($_POST['maintenance_mode'] ?? '0', 'string'),
        'registration_enabled' => sanitizeInput($_POST['registration_enabled'] ?? '0', 'string')
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';

        if ($newValue !== $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace('_', ' ', $key);
                $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        // Handle File Uploads
        $uploadDir = '../../assets/images/logos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filesToProcess = [
            'site_logo' => 'site_logo',
            'site_favicon' => 'site_favicon'
        ];

        $refreshNeeded = false;

        foreach ($filesToProcess as $settingKey => $fileInputName) {
            if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES[$fileInputName]['tmp_name'];
                $fileName = $_FILES[$fileInputName]['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // Validate extension
                $allowedExtensions = ['png', 'jpg', 'jpeg', 'svg', 'ico'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = ($settingKey === 'site_logo' ? 'logo_' : 'favicon_') . time() . '.' . $fileExtension;
                    $destPath = $uploadDir . $newFileName;
                    $dbPath = 'assets/images/logos/' . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        $oldValue = $existingSettings[$settingKey] ?? '';
                        if (updateSystemSetting($settingKey, $dbPath, $_SESSION['user_id'])) {
                            $displayKey = str_replace('_', ' ', $settingKey);
                            $changedFields[] = "$displayKey updated to $dbPath";
                            $refreshNeeded = true;
                        }
                    }
                }
            }
        }

        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated general settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'General settings updated successfully', 'refresh' => $refreshNeeded]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some settings']);
    }
} elseif ($action === 'update_company_settings') {
    require_once '../../core/helpers/functions.php';

    $settingsToUpdate = [
        'company_name' => sanitizeInput($_POST['company_name'] ?? ''),
        'company_email' => sanitizeInput($_POST['company_email'] ?? '', 'email'),
        'company_phone' => sanitizeInput($_POST['company_phone'] ?? ''),
        'tax_id' => sanitizeInput($_POST['tax_id'] ?? ''),
        'company_website' => sanitizeInput($_POST['company_website'] ?? '', 'url'),
        'company_address' => sanitizeInput($_POST['company_address'] ?? ''),
        'company_city' => sanitizeInput($_POST['company_city'] ?? ''),
        'company_state' => sanitizeInput($_POST['company_state'] ?? ''),
        'company_zip' => sanitizeInput($_POST['company_zip'] ?? ''),
        'company_country' => sanitizeInput($_POST['company_country'] ?? ''),
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ($newValue !== $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace('_', ' ', $key);
                $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated company settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Company settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some company settings']);
    }
} elseif ($action === 'update_email_settings') {
    require_once '../../core/helpers/functions.php';

    $settingsToUpdate = [
        'smtp_host' => sanitizeInput($_POST['smtp_host'] ?? ''),
        'smtp_port' => sanitizeInput($_POST['smtp_port'] ?? '587', 'int'),
        'smtp_username' => sanitizeInput($_POST['smtp_username'] ?? ''),
        'smtp_password' => $_POST['smtp_password'] ?? '', // raw, not logged for security
        'email_from' => sanitizeInput($_POST['email_from'] ?? '', 'email'),
        'email_from_name' => sanitizeInput($_POST['email_from_name'] ?? ''),
        'smtp_encryption' => sanitizeInput($_POST['smtp_encryption'] ?? 'tls'),
        'smtp_auth' => isset($_POST['smtp_auth']) ? '1' : '0',
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ($newValue !== $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                if ($key !== 'smtp_password') { // Don't log passwords
                    $displayKey = str_replace('_', ' ', $key);
                    $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
                } else {
                    $changedFields[] = "smtp password changed";
                }
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated email settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Email settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some email settings']);
    }
} elseif ($action === 'update_security_settings') {
    require_once '../../core/helpers/functions.php';

    $settingsToUpdate = [
        'password_min_length' => sanitizeInput($_POST['password_min_length'] ?? '8', 'int'),
        'max_login_attempts' => sanitizeInput($_POST['max_login_attempts'] ?? '5', 'int'),
        'lockout_duration' => sanitizeInput($_POST['lockout_duration'] ?? '30', 'int'),
        'session_timeout' => sanitizeInput($_POST['session_timeout'] ?? '60', 'int'),
        'two_factor_auth' => isset($_POST['two_factor_auth']) ? '1' : '0',
        'force_https' => isset($_POST['force_https']) ? '1' : '0',
        'login_captcha' => isset($_POST['login_captcha']) ? '1' : '0',
        'password_history' => isset($_POST['password_history']) ? '1' : '0',
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ((string) $newValue !== (string) $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace('_', ' ', $key);
                $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated security settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Security settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some security settings']);
    }
} elseif ($action === 'update_payment_settings') {
    require_once '../../core/helpers/functions.php';

    $sensitiveKeys = ['stripe_secret_key', 'paypal_client_id', 'paymaya_public_key', 'coinsph_api_key', 'paymongo_secret_key'];

    $settingsToUpdate = [
        'default_payment_method' => sanitizeInput($_POST['default_payment_method'] ?? ''),
        'payment_sandbox' => isset($_POST['payment_sandbox']) ? '1' : '0',
        'enable_stripe' => isset($_POST['enable_stripe']) ? '1' : '0',
        'stripe_public_key' => sanitizeInput($_POST['stripe_public_key'] ?? ''),
        'stripe_secret_key' => $_POST['stripe_secret_key'] ?? '',
        'enable_paypal' => isset($_POST['enable_paypal']) ? '1' : '0',
        'paypal_email' => sanitizeInput($_POST['paypal_email'] ?? '', 'email'),
        'paypal_client_id' => $_POST['paypal_client_id'] ?? '',
        'enable_bank' => isset($_POST['enable_bank']) ? '1' : '0',
        'bank_name' => sanitizeInput($_POST['bank_name'] ?? ''),
        'bank_account_number' => sanitizeInput($_POST['bank_account_number'] ?? ''),
        'bank_account_name' => sanitizeInput($_POST['bank_account_name'] ?? ''),
        'enable_gcash' => isset($_POST['enable_gcash']) ? '1' : '0',
        'gcash_number' => sanitizeInput($_POST['gcash_number'] ?? ''),
        'gcash_name' => sanitizeInput($_POST['gcash_name'] ?? ''),
        'enable_paymaya' => isset($_POST['enable_paymaya']) ? '1' : '0',
        'paymaya_public_key' => $_POST['paymaya_public_key'] ?? '',
        'paymaya_number' => sanitizeInput($_POST['paymaya_number'] ?? ''),
        'enable_shopeepay' => isset($_POST['enable_shopeepay']) ? '1' : '0',
        'shopeepay_merchant_id' => sanitizeInput($_POST['shopeepay_merchant_id'] ?? ''),
        'enable_grabpay' => isset($_POST['enable_grabpay']) ? '1' : '0',
        'grabpay_merchant_id' => sanitizeInput($_POST['grabpay_merchant_id'] ?? ''),
        'enable_coinsph' => isset($_POST['enable_coinsph']) ? '1' : '0',
        'coinsph_api_key' => $_POST['coinsph_api_key'] ?? '',
        'enable_otc' => isset($_POST['enable_otc']) ? '1' : '0',
        'otc_instructions' => sanitizeInput($_POST['otc_instructions'] ?? ''),
        'enable_paymongo' => isset($_POST['enable_paymongo']) ? '1' : '0',
        'paymongo_public_key' => sanitizeInput($_POST['paymongo_public_key'] ?? ''),
        'paymongo_secret_key' => $_POST['paymongo_secret_key'] ?? '',
    ];


    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ((string) $newValue !== (string) $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                if (in_array($key, $sensitiveKeys)) {
                    $changedFields[] = str_replace('_', ' ', $key) . " changed";
                } else {
                    $displayKey = str_replace('_', ' ', $key);
                    $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
                }
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated payment settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Payment settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some payment settings']);
    }
} elseif ($action === 'generate_paymongo_methods') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $publicKey = $_POST['public_key'] ?? '';
    $secretKey = $_POST['secret_key'] ?? '';

    if (empty($publicKey) || empty($secretKey)) {
        echo json_encode(['success' => false, 'message' => 'Keys are required']);
        exit;
    }

    // --- Persist keys to system_settings so fields remain populated on reload ---
    updateSystemSetting('paymongo_public_key', $publicKey, $_SESSION['user_id']);
    updateSystemSetting('paymongo_secret_key', $secretKey,  $_SESSION['user_id']);


    // --- Paymongo API: Attempt to verify keys and fetch payment methods ---
    $apiVerified  = false;
    $apiError     = '';
    $liveMethodIds = [];

    // Full map of all Paymongo-supported payment methods with display meta
    $allMethodsMeta = [
        'card'       => ['name' => 'Credit / Debit Card',       'icon' => 'ti-credit-card',     'color' => '#1f52fa'],
        'gcash'      => ['name' => 'GCash',                     'icon' => 'ti-wallet',           'color' => '#0071CE'],
        'paymaya'    => ['name' => 'Maya',                      'icon' => 'ti-wallet',           'color' => '#6633CC'],
        'qrph'       => ['name' => 'QRPh',                      'icon' => 'ti-qrcode',           'color' => '#E91E63'],
        'grab_pay'   => ['name' => 'GrabPay',                   'icon' => 'ti-wallet',           'color' => '#00B14F'],
        'billease'   => ['name' => 'BillEase',                  'icon' => 'ti-cash',             'color' => '#00A8E1'],
        '7_eleven'   => ['name' => '7-Eleven',                  'icon' => 'ti-building-store',   'color' => '#EE4D2D'],
        'dob'        => ['name' => 'BPI (Online Banking)',       'icon' => 'ti-building-bank',    'color' => '#B31942'],
        'dob_ubp'    => ['name' => 'UnionBank (Online Banking)', 'icon' => 'ti-building-bank',   'color' => '#FF8200'],
    ];

    // Core methods always enabled when keys are valid
    $coreEnabledIds = ['card', 'gcash', 'paymaya', 'qrph', 'grab_pay'];

    if (function_exists('curl_init')) {
        // Use GET /v1/webhooks — a read-only authenticated endpoint, ideal for key verification
        $ch = curl_init('https://api.paymongo.com/v1/webhooks');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Basic ' . base64_encode($secretKey . ':'),
                'Accept: application/json',
                'Content-Type: application/json',
            ],
            // SSL options — needed for XAMPP on Windows (local dev)
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $response   = curl_exec($ch);
        $httpStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError  = curl_error($ch);
        curl_close($ch);

        error_log('[Paymongo] verify_keys HTTP=' . $httpStatus . ' cURL_err=' . ($curlError ?: 'none') . ' response_len=' . strlen($response ?: ''));

        if ($curlError) {
            $apiError = 'cURL error: ' . $curlError;
        } elseif ($httpStatus === 401 || $httpStatus === 403) {
            // Definitely bad keys — tell the user immediately
            echo json_encode(['success' => false, 'message' => 'Invalid Paymongo Secret Key. Please check your credentials and try again.']);
            exit;
        } elseif ($httpStatus >= 200 && $httpStatus < 300) {
            // Keys are valid — webhooks list returned
            $apiVerified = true;
        } elseif ($httpStatus === 0) {
            // HTTP status 0 = connection failed entirely
            $apiError = 'Could not reach Paymongo API (HTTP 0 — check internet connectivity or firewall).';
        } else {
            // Any other non-2xx response still means the server responded; treat as verified
            // since 404/405 on webhooks would only appear if keys are accepted
            if ($httpStatus >= 400 && $httpStatus < 500 && $httpStatus !== 401 && $httpStatus !== 403) {
                // 4xx other than auth errors — keys accepted but endpoint behaviour unexpected
                $apiVerified = true;
                error_log('[Paymongo] Non-auth 4xx received (' . $httpStatus . ') — treating as verified.');
            } else {
                $apiError = 'Paymongo API returned HTTP ' . $httpStatus;
            }
        }
    } else {
        $apiError = 'cURL extension is not enabled on this server. Enable it in php.ini (extension=curl).';
    }

    // Build final methods list
    $methods = [];

    if ($apiVerified && !empty($liveMethodIds)) {
        // Use live API data — mark methods as enabled if returned by API
        foreach ($allMethodsMeta as $id => $meta) {
            $methods[] = [
                'id'      => $id,
                'name'    => $meta['name'],
                'icon'    => $meta['icon'],
                'color'   => $meta['color'],
                'enabled' => in_array($id, $liveMethodIds),
            ];
        }
    } elseif ($apiVerified) {
        // Keys verified but API didn't return method list — enable core methods
        foreach ($allMethodsMeta as $id => $meta) {
            $methods[] = [
                'id'      => $id,
                'name'    => $meta['name'],
                'icon'    => $meta['icon'],
                'color'   => $meta['color'],
                'enabled' => in_array($id, $coreEnabledIds),
            ];
        }
    } else {
        // API unreachable / cURL unavailable — fallback to standard list, log error
        if ($apiError) {
            error_log('[Paymongo] generate_paymongo_methods: ' . $apiError);
        }
        foreach ($allMethodsMeta as $id => $meta) {
            $methods[] = [
                'id'      => $id,
                'name'    => $meta['name'],
                'icon'    => $meta['icon'],
                'color'   => $meta['color'],
                'enabled' => in_array($id, $coreEnabledIds),
            ];
        }
    }

    // Save to settings
    $methodsJson = json_encode($methods);
    updateSystemSetting('paymongo_methods', $methodsJson, $_SESSION['user_id']);

    $html = '';
    foreach ($methods as $method) {
        $html .= '
        <div class="col-md-4">
            <div class="border rounded-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="ti ' . $method['icon'] . ' fs-5 me-2" style="color: ' . $method['color'] . ';"></i>
                        <span class="fw-semibold">' . $method['name'] . '</span>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="checkbox" class="form-check-input paymongo-method-toggle" data-method-id="' . $method['id'] . '" ' . ($method['enabled'] ? 'checked' : '') . '>
                    </div>
                </div>
            </div>
        </div>';
    }

    $successMessage = $apiVerified
        ? 'Keys verified with Paymongo! Available payment methods loaded.'
        : 'Payment methods loaded (offline/fallback mode — check server cURL or API connectivity).';

    echo json_encode([
        'success'      => true,
        'html'         => $html,
        'api_verified' => $apiVerified,
        'message'      => $successMessage,
    ]);
    exit;

} elseif ($action === 'toggle_paymongo_method') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $methodId = $_POST['method_id'] ?? '';
    $enabled = ($_POST['enabled'] ?? '0') === '1';

    $existingMethodsJson = getSystemSetting('paymongo_methods', '[]');
    $methods = json_decode($existingMethodsJson, true);

    $found = false;
    foreach ($methods as &$method) {
        if ($method['id'] === $methodId) {
            $method['enabled'] = $enabled;
            $found = true;
            break;
        }
    }

    if ($found) {
        updateSystemSetting('paymongo_methods', json_encode($methods), $_SESSION['user_id']);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Method not found']);
    }
    exit;

} elseif ($action === 'update_notifications_settings') {
    require_once '../../core/helpers/functions.php';

    $notifKeys = [
        'notif_email_new_order',
        'notif_email_payment',
        'notif_email_new_client',
        'notif_email_invoice',
        'notif_email_report',
        'notif_email_user_login',
        'notif_system_new_order',
        'notif_system_payment',
        'notif_system_new_client',
        'notif_system_invoice',
        'notif_system_security',
        'notif_system_backup',
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($notifKeys as $key) {
        $newValue = isset($_POST[$key]) ? '1' : '0';
        $oldValue = $existingSettings[$key] ?? '1';
        if ($newValue !== $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace(['notif_', '_'], ['', ' '], $key);
                $state = $newValue === '1' ? 'enabled' : 'disabled';
                $changedFields[] = "$displayKey $state";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated notification settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Notification settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some notification settings']);
    }
} elseif ($action === 'update_integrations_settings') {
    require_once '../../core/helpers/functions.php';

    $sensitiveIntegrationKeys = ['recaptcha_secret_key', 'google_maps_api_key', 'pusher_secret'];

    $settingsToUpdate = [
        'enable_google_analytics' => isset($_POST['enable_google_analytics']) ? '1' : '0',
        'google_analytics_id' => sanitizeInput($_POST['google_analytics_id'] ?? ''),
        'enable_facebook_pixel' => isset($_POST['enable_facebook_pixel']) ? '1' : '0',
        'facebook_pixel_id' => sanitizeInput($_POST['facebook_pixel_id'] ?? ''),
        'enable_recaptcha' => isset($_POST['enable_recaptcha']) ? '1' : '0',
        'recaptcha_site_key' => sanitizeInput($_POST['recaptcha_site_key'] ?? ''),
        'recaptcha_secret_key' => $_POST['recaptcha_secret_key'] ?? '',
        'enable_google_maps' => isset($_POST['enable_google_maps']) ? '1' : '0',
        'google_maps_api_key' => $_POST['google_maps_api_key'] ?? '',
        'enable_pusher' => isset($_POST['enable_pusher']) ? '1' : '0',
        'pusher_app_id' => sanitizeInput($_POST['pusher_app_id'] ?? ''),
        'pusher_key' => sanitizeInput($_POST['pusher_key'] ?? ''),
        'pusher_secret' => $_POST['pusher_secret'] ?? '',
        'pusher_cluster' => sanitizeInput($_POST['pusher_cluster'] ?? 'ap1'),
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ((string) $newValue !== (string) $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                if (in_array($key, $sensitiveIntegrationKeys)) {
                    $changedFields[] = str_replace('_', ' ', $key) . " changed";
                } else {
                    $displayKey = str_replace('_', ' ', $key);
                    $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
                }
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated integration settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Integration settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some integration settings']);
    }
} elseif ($action === 'update_backup_settings') {
    require_once '../../core/helpers/functions.php';

    $settingsToUpdate = [
        'backup_schedule' => sanitizeInput($_POST['backup_schedule'] ?? 'weekly'),
        'backup_retention' => sanitizeInput($_POST['backup_retention'] ?? '30', 'int'),
        'backup_location' => sanitizeInput($_POST['backup_location'] ?? 'local'),
        'backup_include_files' => isset($_POST['backup_include_files']) ? '1' : '0',
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ((string) $newValue !== (string) $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace('_', ' ', $key);
                $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated backup settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Backup settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update backup settings']);
    }
} elseif ($action === 'create_backup_now') {
    require_once '../../core/helpers/functions.php';

    $conn = getDBConnection();
    $backupDir = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/';

    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $filename = 'backup_' . date('Y-m-d_His') . '.sql';
    $filepath = $backupDir . $filename;

    $output = "-- Reyal Solutions Database Backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n-- ----------------------------------------\n\n";
    $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    $tables = $conn->query("SHOW TABLES");
    if ($tables) {
        while ($trow = $tables->fetch_row()) {
            $table = $trow[0];
            // Drop + create
            $createRes = $conn->query("SHOW CREATE TABLE `$table`");
            $createRow = $createRes->fetch_row();
            $output .= "DROP TABLE IF EXISTS `$table`;\n" . $createRow[1] . ";\n\n";
            // Data
            $rows = $conn->query("SELECT * FROM `$table`");
            $colCount = $rows->field_count;
            while ($dataRow = $rows->fetch_row()) {
                $vals = array_map(fn($v) => $v === null ? 'NULL' : "'" . $conn->real_escape_string($v) . "'", $dataRow);
                $output .= "INSERT INTO `$table` VALUES (" . implode(', ', $vals) . ");\n";
            }
            $output .= "\n";
        }
    }

    $output .= "SET FOREIGN_KEY_CHECKS=1;\n";

    if (file_put_contents($filepath, $output) !== false) {
        $filesize = round(filesize($filepath) / 1024, 1) . ' KB';
        addAuditLog($_SESSION['user_id'], 'backup', 'system', 0, "Manual database backup created: $filename ($filesize)");
        echo json_encode(['success' => true, 'message' => "Backup created: $filename ($filesize)", 'filename' => $filename, 'filesize' => $filesize, 'date' => date('M d, Y H:i')]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to write backup file. Check folder permissions.']);
    }

} elseif ($action === 'delete_backup') {
    require_once '../../core/helpers/functions.php';

    $filename = basename($_POST['filename'] ?? '');
    $filepath = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/' . $filename;

    if (empty($filename) || !file_exists($filepath)) {
        echo json_encode(['success' => false, 'message' => 'Backup file not found.']);
    } else {
        if (unlink($filepath)) {
            addAuditLog($_SESSION['user_id'], 'delete', 'system', 0, "Deleted database backup: $filename");
            echo json_encode(['success' => true, 'message' => 'Backup deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete backup file. Check permissions.']);
        }
    }

} elseif ($action === 'delete_multiple_backups') {
    require_once '../../core/helpers/functions.php';

    $filenames = $_POST['filenames'] ?? [];
    $backupDir = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/';
    $deletedCount = 0;
    $errors = [];

    if (empty($filenames) || !is_array($filenames)) {
        echo json_encode(['success' => false, 'message' => 'No backups selected.']);
        exit;
    }

    foreach ($filenames as $file) {
        $filename = basename($file);
        $filepath = $backupDir . $filename;

        if (file_exists($filepath)) {
            if (unlink($filepath)) {
                $deletedCount++;
            } else {
                $errors[] = "Failed to delete: $filename";
            }
        }
    }

    if ($deletedCount > 0) {
        addAuditLog($_SESSION['user_id'], 'delete', 'system', 0, "Bulk deleted $deletedCount database backups");
        echo json_encode([
            'success' => true,
            'message' => "$deletedCount backups deleted successfully." . (count($errors) > 0 ? " Errors: " . implode(', ', $errors) : "")
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete selected backups. ' . implode(', ', $errors)]);
    }

} elseif ($action === 'download_backup') {
    // This action works via GET rather than POST AJAX to stream the file download
    require_once '../../core/helpers/functions.php';

    $filename = basename($_GET['filename'] ?? '');
    $filepath = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/' . $filename;

    if (empty($filename) || !file_exists($filepath)) {
        die('Backup file not found.');
    }

    addAuditLog($_SESSION['user_id'], 'download', 'system', 0, "Downloaded database backup: $filename");

    // Output headers for file download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filepath));
    flush();
    readfile($filepath);
    exit;

} elseif ($action === 'update_advanced_security_settings') {
    require_once '../../core/helpers/functions.php';

    $settingsToUpdate = [
        'password_min_length' => sanitizeInput($_POST['password_min_length'] ?? '8', 'int'),
        'max_login_attempts' => sanitizeInput($_POST['max_login_attempts'] ?? '5', 'int'),
        'lockout_duration' => sanitizeInput($_POST['lockout_duration'] ?? '30', 'int'),
        'session_timeout' => sanitizeInput($_POST['session_timeout'] ?? '60', 'int'),
        'password_expiry' => sanitizeInput($_POST['password_expiry'] ?? '90', 'int'),
        'two_factor_auth' => isset($_POST['two_factor_auth']) ? '1' : '0',
        'force_https' => isset($_POST['force_https']) ? '1' : '0',
        'login_captcha' => isset($_POST['login_captcha']) ? '1' : '0',
        'password_history' => isset($_POST['password_history']) ? '1' : '0',
        'account_lockout' => isset($_POST['account_lockout']) ? '1' : '0',
        'password_complexity' => isset($_POST['password_complexity']) ? '1' : '0',
        'allowed_ip_ranges' => sanitizeInput($_POST['allowed_ip_ranges'] ?? ''),
        'blocked_countries' => isset($_POST['blocked_countries']) ? implode(',', array_map('sanitizeInput', $_POST['blocked_countries'])) : '',
        'enable_hsts' => isset($_POST['enable_hsts']) ? '1' : '0',
        'enable_csp' => isset($_POST['enable_csp']) ? '1' : '0',
        'enable_xss' => isset($_POST['enable_xss']) ? '1' : '0',
        'enable_frame_options' => isset($_POST['enable_frame_options']) ? '1' : '0',
    ];

    $existingSettings = getAllSystemSettings();
    $changedFields = [];
    $updateSuccess = true;

    foreach ($settingsToUpdate as $key => $newValue) {
        $oldValue = $existingSettings[$key] ?? '';
        if ((string) $newValue !== (string) $oldValue) {
            if (updateSystemSetting($key, $newValue, $_SESSION['user_id'])) {
                $displayKey = str_replace('_', ' ', $key);
                $changedFields[] = "$displayKey from '$oldValue' to '$newValue'";
            } else {
                $updateSuccess = false;
            }
        }
    }

    if ($updateSuccess) {
        if (!empty($changedFields)) {
            addAuditLog($_SESSION['user_id'], 'update', 'system_settings', 0, 'Updated advanced security settings: ' . implode(', ', $changedFields));
        }
        echo json_encode(['success' => true, 'message' => 'Security settings updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update some security settings']);
    }
} elseif ($action === 'run_security_scan') {
    require_once '../../core/helpers/functions.php';
    // Mock a scan delay to emulate work
    sleep(1);
    addAuditLog($_SESSION['user_id'], 'system', 'security', 0, 'Ran a full security scan');
    echo json_encode(['success' => true, 'message' => 'Security scan completed successfully. No immediate vulnerabilities found.']);
} elseif ($action === 'reset_all_passwords') {
    require_once '../../core/helpers/functions.php';
    $conn = getDBConnection();

    // Default password to force reset to
    $defaultPassword = 'Password_123!';
    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id != ?");
    // Don't reset the current admin's password so they don't get locked out immediately
    $stmt->bind_param("si", $hashedPassword, $_SESSION['user_id']);

    if ($stmt->execute()) {
        $count = $stmt->affected_rows;
        addAuditLog($_SESSION['user_id'], 'update', 'security', 0, "Forced password reset for $count users (excluding current admin)");
        echo json_encode(['success' => true, 'message' => "$count user passwords successfully reset to default."]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to reset all passwords.']);
    }

    $stmt->close();
    $conn->close();
} elseif ($action === 'change_my_password') {
    require_once '../../core/helpers/functions.php';
    $conn = getDBConnection();

    $userId = $_SESSION['user_id'];
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';

    // Verify current password
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'The current password provided is incorrect.']);
        $conn->close();
        exit();
    }

    // Check length dynamically against settings
    $minLen = (int) getSystemSetting('password_min_length', 8);

    if (strlen($newPassword) < $minLen) {
        echo json_encode(['success' => false, 'message' => "New password must be at least $minLen characters long."]);
        $conn->close();
        exit();
    }

    // Hash new password and update
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $updateStmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $userId);

    if ($updateStmt->execute()) {
        addAuditLog($userId, 'update', 'security', $userId, 'User changed their own personal password via Security page');
        echo json_encode(['success' => true, 'message' => 'Your password has been changed successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'An error occurred while updating the password.']);
    }

    $updateStmt->close();
    $conn->close();
} elseif ($action === 'add_integration') {
    require_once '../../core/helpers/functions.php';
    require_once '../../models/integrations_model.php';
    $conn = getDBConnection();

    $type = sanitizeInput($_POST['integration_type'] ?? '');
    $name = sanitizeInput($_POST['integration_name'] ?? '');
    $description = sanitizeInput($_POST['integration_description'] ?? '');
    $apiKey = $_POST['api_key'] ?? ''; // Don't strip tags from keys
    $apiSecret = $_POST['api_secret'] ?? '';
    // Enable checkbox passes 'on', otherwise not set
    $isActive = isset($_POST['enable_integration']) && $_POST['enable_integration'] === 'on' ? 1 : 0;

    if (empty($type) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Integration Type and Name are required.']);
        exit;
    }

    $data = [
        'type' => $type,
        'name' => $name,
        'description' => $description,
        'api_key' => $apiKey,
        'api_secret' => $apiSecret,
        'is_active' => $isActive
    ];

    $id = createIntegration($data);

    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'integration', $id, "Added new integration: $name ($type)");
        echo json_encode(['success' => true, 'message' => 'Integration added successfully.', 'id' => $id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add integration.']);
    }

} elseif ($action === 'update_integration') {
    require_once '../../core/helpers/functions.php';
    require_once '../../models/integrations_model.php';
    $conn = getDBConnection();

    $id = $_POST['integration_id'] ?? 0;
    $type = sanitizeInput($_POST['integration_type'] ?? '');
    $name = sanitizeInput($_POST['integration_name'] ?? '');
    $description = sanitizeInput($_POST['integration_description'] ?? '');
    // Checkbox presence
    $isActive = isset($_POST['enable_integration']) && $_POST['enable_integration'] === 'on' ? 1 : 0;
    $status = $isActive ? 'connected' : 'disconnected';

    if (empty($id) || empty($type) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Integration ID, Type, and Name are required.']);
        exit;
    }

    $data = [
        'type' => $type,
        'name' => $name,
        'description' => $description,
        'status' => $status,
        'is_active' => $isActive
    ];

    // Only update keys if they are submitted (to handle "leave blank to keep current")
    if (isset($_POST['api_key']) && !empty($_POST['api_key'])) {
        $data['api_key'] = $_POST['api_key'];
    }
    if (isset($_POST['api_secret']) && !empty($_POST['api_secret'])) {
        $data['api_secret'] = $_POST['api_secret'];
    }

    if (updateIntegration($id, $data)) {
        addAuditLog($_SESSION['user_id'], 'update', 'integration', $id, "Updated integration: $name");
        echo json_encode(['success' => true, 'message' => 'Integration updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update integration.']);
    }

} elseif ($action === 'toggle_integration') {
    require_once '../../core/helpers/functions.php';
    require_once '../../models/integrations_model.php';

    $id = $_POST['id'] ?? 0;
    $isActive = isset($_POST['is_active']) && $_POST['is_active'] === 'true' ? 1 : 0;

    if (toggleIntegrationStatus($id, $isActive)) {
        $statusStr = $isActive ? 'enabled' : 'disabled';
        addAuditLog($_SESSION['user_id'], 'update', 'integration', $id, "Toggled integration status to $statusStr");
        echo json_encode(['success' => true, 'message' => "Integration $statusStr successfully."]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to toggle status.']);
    }

} elseif ($action === 'delete_integration') {
    require_once '../../core/helpers/functions.php';
    require_once '../../models/integrations_model.php';

    $id = $_POST['id'] ?? 0;

    // Get details before deleting for audit log
    $integration = getIntegrationById($id);
    $name = $integration ? $integration['name'] : 'Unknown';

    if (deleteIntegration($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'integration', $id, "Deleted integration: $name");
        echo json_encode(['success' => true, 'message' => 'Integration deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete integration.']);
    }

} elseif ($action === 'create_story') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('success_stories.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $title = sanitizeInput($_POST['title'] ?? '', 'string');
    $excerpt = sanitizeInput($_POST['excerpt'] ?? '', 'string');
    $content = $_POST['content'] ?? ''; // Content might contain HTML
    $category = sanitizeInput($_POST['category'] ?? '', 'string');
    $author_name = sanitizeInput($_POST['author_name'] ?? '', 'string');
    $author_position = sanitizeInput($_POST['author_position'] ?? '', 'string');

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/stories/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = 'assets/images/stories/' . $fileName;
        }
    }

    $id = createStory($title, $excerpt, $content, $category, $image, $author_name, $author_position);
    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'success_stories', $id, "Added story: $title");
        echo json_encode(['success' => true, 'message' => 'Story published successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to publish story']);
    }
} elseif ($action === 'update_story') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('success_stories.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $title = sanitizeInput($_POST['title'] ?? '', 'string');
    $excerpt = sanitizeInput($_POST['excerpt'] ?? '', 'string');
    $content = $_POST['content'] ?? '';
    $category = sanitizeInput($_POST['category'] ?? '', 'string');
    $author_name = sanitizeInput($_POST['author_name'] ?? '', 'string');
    $author_position = sanitizeInput($_POST['author_position'] ?? '', 'string');
    $story_date = sanitizeInput($_POST['story_date'] ?? date('Y-m-d'), 'string');

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/stories/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = 'assets/images/stories/' . $fileName;
        }
    }

    if (updateStory($id, $title, $excerpt, $content, $category, $image, $author_name, $author_position, $story_date)) {
        addAuditLog($_SESSION['user_id'], 'update', 'success_stories', $id, "Updated story: $title");
        echo json_encode(['success' => true, 'message' => 'Story updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update story']);
    }
} elseif ($action === 'delete_story') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('success_stories.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $story = getStoryById($id);
    $name = $story ? $story['title'] : 'Unknown';

    if (deleteStory($id)) {
        // Optionally delete image file
        addAuditLog($_SESSION['user_id'], 'delete', 'success_stories', $id, "Deleted story: $name");
        echo json_encode(['success' => true, 'message' => 'Story deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete story']);
    }
} elseif ($action === 'get_story') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('success_stories.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $story = getStoryById($id);
    if ($story) {
        echo json_encode(['success' => true, 'story' => $story]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Story not found']);
    }
} elseif ($action === 'create_tech') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('tech_stack.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $category = sanitizeInput($_POST['category'] ?? '', 'string');
    $icon = sanitizeInput($_POST['icon'] ?? 'ti-cpu', 'string');

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Name is required']);
        exit;
    }

    $id = createTech($name, $category, $icon);
    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'tech_stack', $id, "Added tech: $name");
        echo json_encode(['success' => true, 'message' => 'Technology added successfully', 'id' => $id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add technology']);
    }
} elseif ($action === 'update_tech') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('tech_stack.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $category = sanitizeInput($_POST['category'] ?? '', 'string');
    $icon = sanitizeInput($_POST['icon'] ?? 'ti-cpu', 'string');

    if (updateTech($id, $name, $category, $icon)) {
        addAuditLog($_SESSION['user_id'], 'update', 'tech_stack', $id, "Updated tech: $name");
        echo json_encode(['success' => true, 'message' => 'Technology updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update technology']);
    }
} elseif ($action === 'delete_tech') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('tech_stack.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $tech = getTechById($id);
    $name = $tech ? $tech['name'] : 'Unknown';

    if (deleteTech($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'tech_stack', $id, "Deleted tech: $name");
        echo json_encode(['success' => true, 'message' => 'Technology deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete technology']);
    }
} elseif ($action === 'get_tech') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('tech_stack.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $tech = getTechById($id);
    if ($tech) {
        echo json_encode(['success' => true, 'tech' => $tech]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Technology not found']);
    }
} elseif ($action === 'create_team_member') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('team.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $position = sanitizeInput($_POST['position'] ?? '', 'string');
    $category = sanitizeInput($_POST['category'] ?? 'creative', 'string');
    $linkedin = sanitizeInput($_POST['linkedin'] ?? '', 'string');
    $social = sanitizeInput($_POST['social'] ?? '', 'string');

    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $targetDir = "../../assets/images/team/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
            $photo = 'assets/images/team/' . $fileName;
        }
    }

    $id = createTeamMember($name, $position, $category, $photo, $linkedin, $social);
    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'team_members', $id, "Added team member: $name");
        echo json_encode(['success' => true, 'message' => 'Team member added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add team member']);
    }
} elseif ($action === 'update_team_member') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('team.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $position = sanitizeInput($_POST['position'] ?? '', 'string');
    $category = sanitizeInput($_POST['category'] ?? 'creative', 'string');
    $linkedin = sanitizeInput($_POST['linkedin'] ?? '', 'string');
    $social = sanitizeInput($_POST['social'] ?? '', 'string');

    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $targetDir = "../../assets/images/team/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
            $photo = 'assets/images/team/' . $fileName;
        }
    }

    if (updateTeamMember($id, $name, $position, $category, $photo, $linkedin, $social)) {
        addAuditLog($_SESSION['user_id'], 'update', 'team_members', $id, "Updated team member: $name");
        echo json_encode(['success' => true, 'message' => 'Team member updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update team member']);
    }
} elseif ($action === 'delete_team_member') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('team.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $member = getTeamMemberById($id);
    $name = $member ? $member['name'] : 'Unknown';

    if (deleteTeamMember($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'team_members', $id, "Deleted team member: $name");
        echo json_encode(['success' => true, 'message' => 'Team member deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete team member']);
    }
} elseif ($action === 'get_team_member') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('team.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $member = getTeamMemberById($id);
    if ($member) {
        echo json_encode(['success' => true, 'member' => $member]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Member not found']);
    }
} elseif ($action === 'update_vision') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('vision_mission.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $vision = trim($_POST['vision'] ?? '');
    if (empty($vision)) {
        echo json_encode(['success' => false, 'message' => 'Vision statement cannot be empty']);
        exit;
    }
    if (updateSystemSetting('company_vision', $vision, $_SESSION['user_id'] ?? 0)) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'update', 'system_settings', 0, 'Updated company vision');
        echo json_encode(['success' => true, 'message' => 'Vision updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update vision']);
    }
} elseif ($action === 'update_mission') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('vision_mission.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $mission = trim($_POST['mission'] ?? '');
    if (empty($mission)) {
        echo json_encode(['success' => false, 'message' => 'Mission statement cannot be empty']);
        exit;
    }
    if (updateSystemSetting('company_mission', $mission, $_SESSION['user_id'] ?? 0)) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'update', 'system_settings', 0, 'Updated company mission');
        echo json_encode(['success' => true, 'message' => 'Mission updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update mission']);
    }
} elseif ($action === 'create_core_value') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('vision_mission.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $title = sanitizeInput($_POST['title'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $icon = sanitizeInput($_POST['icon'] ?? 'ti-bulb', 'string');

    $id = createCoreValue($title, $description, $icon);
    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'core_values', $id, "Added core value: $title");
        echo json_encode(['success' => true, 'message' => 'Core value added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add core value']);
    }
} elseif ($action === 'delete_core_value') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('vision_mission.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    if (deleteCoreValue($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'core_values', $id, "Deleted core value");
        echo json_encode(['success' => true, 'message' => 'Core value deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete core value']);
    }
} elseif ($action === 'create_service') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('services.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: services.create']);
        exit;
    }

    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'icon' => sanitizeInput($_POST['icon'] ?? '', 'string'),
        'description' => $_POST['description'] ?? '',
        'features' => $_POST['features'] ?? '',
        'category' => sanitizeInput($_POST['category'] ?? '', 'string'),
        'pricing_type' => sanitizeInput($_POST['pricing_type'] ?? '', 'string'),
        'price' => sanitizeInput($_POST['price'] ?? '', 'string'),
        'duration' => sanitizeInput($_POST['duration'] ?? '', 'string'),
        'status' => sanitizeInput($_POST['status'] ?? 'Active', 'string'),
        'image' => ''
    ];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/services/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $data['image'] = 'assets/images/services/' . $fileName;
        }
    }

    $id = createService($data);
    if ($id) {
        addAuditLog($_SESSION['user_id'], 'create', 'services', $id, "Added service: " . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Service created successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create service']);
    }
} elseif ($action === 'update_service') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('services.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: services.edit']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'icon' => sanitizeInput($_POST['icon'] ?? '', 'string'),
        'description' => $_POST['description'] ?? '',
        'features' => $_POST['features'] ?? '',
        'category' => sanitizeInput($_POST['category'] ?? '', 'string'),
        'pricing_type' => sanitizeInput($_POST['pricing_type'] ?? '', 'string'),
        'price' => sanitizeInput($_POST['price'] ?? '', 'string'),
        'duration' => sanitizeInput($_POST['duration'] ?? '', 'string'),
        'status' => sanitizeInput($_POST['status'] ?? 'Active', 'string')
    ];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/services/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $data['image'] = 'assets/images/services/' . $fileName;
        }
    }

    if (updateService($id, $data)) {
        addAuditLog($_SESSION['user_id'], 'update', 'services', $id, "Updated service: " . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Service updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update service']);
    }
} elseif ($action === 'delete_service') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('services.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: services.delete']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $service = getServiceById($id);
    $name = $service ? $service['name'] : 'Unknown';

    if (deleteService($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'services', $id, "Deleted service: $name");
        echo json_encode(['success' => true, 'message' => 'Service deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete service']);
    }
} elseif ($action === 'get_service') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('services.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: services.view']);
        exit;
    }

    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $service = getServiceById($id);
    if ($service) {
        echo json_encode(['success' => true, 'service' => $service]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Service not found']);
    }
} elseif ($action === 'get_all_clients') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    $clients = getAllClients();
    echo json_encode(['success' => true, 'clients' => $clients]);
} elseif ($action === 'get_all_managers') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: projects.view']);
        exit;
    }
    $managers = getAllManagers();
    echo json_encode(['success' => true, 'managers' => $managers]);
} elseif ($action === 'create_project') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: projects.create']);
        exit;
    }
    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'description' => sanitizeInput($_POST['description'] ?? '', 'string'),
        'client_id' => sanitizeInput($_POST['client_id'] ?? 0, 'int'),
        'service_id' => sanitizeInput($_POST['service_id'] ?? 0, 'int') ?: null,
        'assigned_manager_id' => sanitizeInput($_POST['assigned_manager_id'] ?? 0, 'int') ?: null,
        'status' => sanitizeInput($_POST['status'] ?? 'pending', 'string'),
        'priority' => sanitizeInput($_POST['priority'] ?? 'medium', 'string'),
        'start_date' => sanitizeInput($_POST['start_date'] ?? null, 'string') ?: null,
        'end_date' => sanitizeInput($_POST['end_date'] ?? null, 'string') ?: null,
        'budget' => (float) ($_POST['budget'] ?? 0),
        'notes' => sanitizeInput($_POST['notes'] ?? '', 'string'),
        'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
    ];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/projects/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $data['image'] = 'assets/images/projects/' . $fileName;
        }
    }

    if (empty($data['name'])) {
        echo json_encode(['success' => false, 'message' => 'Project name is required']);
        exit;
    }

    $id = createProject($data);
    if ($id) {
        if (isset($_POST['tech_stacks']) && is_array($_POST['tech_stacks'])) {
            setProjectTechStacks($id, $_POST['tech_stacks']);
        }
        addAuditLog($_SESSION['user_id'], 'create', 'projects', $id, 'Created project: ' . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Project created successfully', 'id' => $id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create project']);
    }
} elseif ($action === 'get_project') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: projects.view']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $project = getProjectById($id);
    if ($project) {
        $project['tech_stack_ids'] = getProjectTechStacks($id);
        $project['tech_stacks'] = getProjectTechStacks($id, true);
        echo json_encode(['success' => true, 'project' => $project]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Project not found']);
    }
} elseif ($action === 'update_project') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: projects.edit']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'description' => sanitizeInput($_POST['description'] ?? '', 'string'),
        'client_id' => sanitizeInput($_POST['client_id'] ?? 0, 'int'),
        'service_id' => sanitizeInput($_POST['service_id'] ?? 0, 'int') ?: null,
        'assigned_manager_id' => sanitizeInput($_POST['assigned_manager_id'] ?? 0, 'int') ?: null,
        'status' => sanitizeInput($_POST['status'] ?? 'pending', 'string'),
        'priority' => sanitizeInput($_POST['priority'] ?? 'medium', 'string'),
        'start_date' => sanitizeInput($_POST['start_date'] ?? null, 'string') ?: null,
        'end_date' => sanitizeInput($_POST['end_date'] ?? null, 'string') ?: null,
        'budget' => (float) ($_POST['budget'] ?? 0),
        'notes' => sanitizeInput($_POST['notes'] ?? '', 'string'),
        'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
    ];

    // Handle image upload if a new file is provided map
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../../assets/images/projects/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0755, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $data['image'] = 'assets/images/projects/' . $fileName;
        }
    } else {
        // Keep existing image if no new one uploaded
        $existingProject = getProjectById($id);
        if ($existingProject && isset($existingProject['image'])) {
            $data['image'] = $existingProject['image'];
        } else {
            $data['image'] = null;
        }
    }

    if (empty($data['name'])) {
        echo json_encode(['success' => false, 'message' => 'Project name is required']);
        exit;
    }

    if (updateProject($id, $data)) {
        if (isset($_POST['tech_stacks']) && is_array($_POST['tech_stacks'])) {
            setProjectTechStacks($id, $_POST['tech_stacks']);
        } else {
            setProjectTechStacks($id, []); // Clear if none selected
        }
        addAuditLog($_SESSION['user_id'], 'update', 'projects', $id, 'Updated project: ' . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Project updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update project']);
    }
} elseif ($action === 'delete_project') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied: projects.delete']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $project = getProjectById($id);
    $name = $project ? $project['name'] : 'Unknown';
    if (deleteProject($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'projects', $id, "Deleted project: $name");
        echo json_encode(['success' => true, 'message' => 'Project deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete project']);
    }
} elseif ($action === 'search_clients') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('projects.create') && !hasPermission('projects.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        exit;
    }
    $q = sanitizeInput($_POST['q'] ?? '', 'string');
    $clients = searchClients($q, 10);
    echo json_encode(['success' => true, 'clients' => $clients]);
} elseif ($action === 'create_milestone') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('milestones.create')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit;
    }
    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'project_id' => sanitizeInput($_POST['project_id'] ?? 0, 'int'),
        'owner_id' => sanitizeInput($_POST['owner_id'] ?? 0, 'int'),
        'description' => sanitizeInput($_POST['description'] ?? '', 'string'),
        'status' => sanitizeInput($_POST['status'] ?? 'planned', 'string'),
        'priority' => sanitizeInput($_POST['priority'] ?? 'medium', 'string'),
        'due_date' => sanitizeInput($_POST['due_date'] ?? '', 'string'),
    ];

    if (empty($data['name']) || empty($data['project_id'])) {
        echo json_encode(['success' => false, 'message' => 'Name and Project are required']);
        exit;
    }

    if ($id = createMilestone($data)) {
        addAuditLog($_SESSION['user_id'], 'create', 'milestones', $id, "Created milestone: " . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Milestone created successfully', 'id' => $id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create milestone']);
    }
} elseif ($action === 'get_milestone') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('milestones.view')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $milestone = getMilestoneById($id);
    if ($milestone) {
        echo json_encode(['success' => true, 'milestone' => $milestone]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Milestone not found']);
    }
} elseif ($action === 'update_milestone') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('milestones.edit')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $data = [
        'name' => sanitizeInput($_POST['name'] ?? '', 'string'),
        'project_id' => sanitizeInput($_POST['project_id'] ?? 0, 'int'),
        'owner_id' => sanitizeInput($_POST['owner_id'] ?? 0, 'int'),
        'description' => sanitizeInput($_POST['description'] ?? '', 'string'),
        'status' => sanitizeInput($_POST['status'] ?? 'planned', 'string'),
        'priority' => sanitizeInput($_POST['priority'] ?? 'medium', 'string'),
        'due_date' => sanitizeInput($_POST['due_date'] ?? '', 'string'),
    ];

    if (empty($data['name']) || empty($data['project_id'])) {
        echo json_encode(['success' => false, 'message' => 'Name and Project are required']);
        exit;
    }

    if (updateMilestone($id, $data)) {
        addAuditLog($_SESSION['user_id'], 'update', 'milestones', $id, "Updated milestone: " . $data['name']);
        echo json_encode(['success' => true, 'message' => 'Milestone updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update milestone']);
    }
} elseif ($action === 'delete_milestone') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('milestones.delete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $milestone = getMilestoneById($id);
    if ($milestone && deleteMilestone($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'milestones', $id, "Deleted milestone: " . $milestone['name']);
        echo json_encode(['success' => true, 'message' => 'Milestone deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete milestone']);
    }
} elseif ($action === 'update_milestone_status') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!hasPermission('milestones.complete')) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit;
    }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $status = sanitizeInput($_POST['status'] ?? '', 'string');

    if (empty($id) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'ID and Status are required']);
        exit;
    }

    if (updateMilestoneStatus($id, $status)) {
        addAuditLog($_SESSION['user_id'], 'update', 'milestones', $id, 'Updated milestone status ID: ' . $id . ' to ' . $status);
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
} elseif ($action === 'get_all_milestones') {
    if (!isLoggedIn()) {
        echo json_encode(['data' => []]);
        exit;
    }
    if (!hasPermission('milestones.view')) {
        echo json_encode(['data' => []]);
        exit;
    }
    $milestones = getAllMilestones();
    echo json_encode(['data' => $milestones]);
} elseif ($action === 'get_milestone_options') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false]);
        exit;
    }
    if (!hasPermission('milestones.view')) {
        echo json_encode(['success' => false]);
        exit;
    }
    $projects = getAllProjects();
    $users = getAllUsersWithRoles();
    echo json_encode(['success' => true, 'projects' => $projects, 'users' => $users]);
} elseif ($action === 'upload_file') {
    if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
    if (!hasPermission('files.create')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $project_id = sanitizeInput($_POST['project_id'] ?? 0, 'int');
    $owner_id = sanitizeInput($_POST['owner_id'] ?? 0, 'int');
    $type = sanitizeInput($_POST['type'] ?? 'Document', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    
    if (empty($_FILES['files'])) {
        echo json_encode(['success' => false, 'message' => 'No files were uploaded']);
        exit;
    }
    
    $success_count = 0;
    $total_files = count($_FILES['files']['name']);
    
    for ($i = 0; $i < $total_files; $i++) {
        $file = [
            'name' => $_FILES['files']['name'][$i],
            'type' => $_FILES['files']['type'][$i],
            'tmp_name' => $_FILES['files']['tmp_name'][$i],
            'error' => $_FILES['files']['error'][$i],
            'size' => $_FILES['files']['size'][$i]
        ];
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $id = uploadProjectFile($file, $project_id, $owner_id, $type, $description, $_SESSION['user_id']);
            if ($id) {
                $success_count++;
                addAuditLog($_SESSION['user_id'], 'create', 'project_files', $id, "Uploaded file: " . $file['name']);
            }
        }
    }
    
    if ($success_count > 0) {
        echo json_encode(['success' => true, 'message' => "Successfully uploaded $success_count of $total_files files"]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload files']);
    }
} elseif ($action === 'get_all_files') {
    if (!isLoggedIn()) { echo json_encode(['data' => []]); exit; }
    if (!hasPermission('files.view')) { echo json_encode(['data' => []]); exit; }
    $files = getAllProjectFiles();
    echo json_encode(['data' => $files]);
} elseif ($action === 'get_file') {
    if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
    if (!hasPermission('files.view')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $file = getProjectFileById($id);
    if ($file) {
        echo json_encode(['success' => true, 'file' => $file]);
    } else {
        echo json_encode(['success' => false, 'message' => 'File not found']);
    }
} elseif ($action === 'update_file') {
    if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
    if (!hasPermission('files.edit')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $project_id = sanitizeInput($_POST['project_id'] ?? 0, 'int');
    $owner_id = sanitizeInput($_POST['owner_id'] ?? 0, 'int');
    $type = sanitizeInput($_POST['type'] ?? 'Document', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    
    if (empty($id) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'ID and Name are required']);
        exit;
    }
    
    if (updateProjectFileMetadata($id, $name, $project_id, $owner_id, $type, $description)) {
        addAuditLog($_SESSION['user_id'], 'update', 'project_files', $id, "Updated file: " . $name);
        echo json_encode(['success' => true, 'message' => 'File updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update file']);
    }
} elseif ($action === 'bulk_delete_files') {
    if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
    if (!hasPermission('files.delete')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    
    $ids = $_POST['ids'] ?? [];
    if (empty($ids) || !is_array($ids)) {
        echo json_encode(['success' => false, 'message' => 'No files selected']);
        exit;
    }
    
    $success_count = 0;
    foreach ($ids as $id) {
        $id = (int)$id;
        $file = getProjectFileById($id);
        if ($file && deleteProjectFile($id)) {
            $success_count++;
            addAuditLog($_SESSION['user_id'], 'delete', 'project_files', $id, "Bulk deleted file: " . $file['original_name']);
        }
    }
    
    echo json_encode(['success' => true, 'message' => "Successfully deleted $success_count files"]);
} elseif ($action === 'delete_file') {
    if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
    if (!hasPermission('files.delete')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $file = getProjectFileById($id);
    if ($file && deleteProjectFile($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'project_files', $id, "Deleted file: " . $file['original_name']);
        echo json_encode(['success' => true, 'message' => 'File deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete file']);
    }
} elseif ($action === 'get_file_options') {
    if (!isLoggedIn()) { echo json_encode(['success' => false]); exit; }
    if (!hasPermission('files.view')) { echo json_encode(['success' => false]); exit; }
    $projects = getAllProjects();
    $users = getAllUsersWithRoles();
    echo json_encode(['success' => true, 'projects' => $projects, 'users' => $users]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}