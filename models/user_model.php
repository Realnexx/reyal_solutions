<?php
// User database queries (MySQLi)

require_once __DIR__ . '/../core/config/database.php';
require_once __DIR__ . '/../core/helpers/functions.php';

/**
 * Get user by email or username
 */
function getUserByUsername($username) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT u.id, u.username, u.email, u.password_hash, u.first_name, u.last_name, u.status, u.role_id, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.username = ? OR u.email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    $stmt->close();
    return null;
}

/**
 * Record login attempt
 */
function recordLoginAttempt($email, $ipAddress, $userAgent, $succeeded) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO login_attempts (email, ip_address, user_agent, succeeded) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $email, $ipAddress, $userAgent, $succeeded);
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}

/**
 * Get recent failed login attempts for an email
 */
function getRecentFailedAttempts($email, $minutes = 10) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM login_attempts WHERE email = ? AND succeeded = 0 AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->bind_param("si", $email, $minutes);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row['count'];
}

/**
 * Get recent failed login attempts for an IP address
 */
function getRecentFailedAttemptsByIP($ipAddress, $minutes = 10) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM login_attempts WHERE ip_address = ? AND succeeded = 0 AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->bind_param("si", $ipAddress, $minutes);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row['count'];
}

/**
 * Update user's last login time
 */
function updateLastLogin($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}

/**
 * Get user roles
 */
function getUserRoles($userId) {
    $conn = getDBConnection();
    
    $sql = "SELECT r.name FROM user_roles ur JOIN roles r ON ur.role_id = r.id WHERE ur.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $roles = [];
    while ($row = $result->fetch_assoc()) {
        $roles[] = $row['name'];
    }
    $stmt->close();
    
    return $roles;
}

/**
 * Get total failed login attempts for a specific user in the last N minutes
 */
function getTotalFailedAttempts($email, $minutes = 10) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM login_attempts WHERE email = ? AND succeeded = 0 AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->bind_param("si", $email, $minutes);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row['count'];
}

/**
 * Get user by ID with role
 */
function getUserById($id) {
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    
    $sql = "SELECT u.*, r.name as role_name, d.name as department_name 
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id 
            LEFT JOIN departments d ON u.department_id = d.id 
            WHERE u.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $user = null;
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $user;
}

/**
 * Get users for DataTables with filtering, searching, and pagination
 */
function getUsersDataTable($params = []) {
    $conn = getDBConnection();
    
    $draw = isset($params['draw']) ? intval($params['draw']) : 1;
    $start = isset($params['start']) ? intval($params['start']) : 0;
    $length = isset($params['length']) ? intval($params['length']) : 10;
    $search = isset($params['search']) ? $params['search'] : '';
    $status = isset($params['status']) ? $params['status'] : '';
    $roleId = isset($params['role_id']) ? intval($params['role_id']) : 0;
    $departmentId = isset($params['department_id']) ? intval($params['department_id']) : 0;
    $orderColumn = isset($params['order_column']) ? intval($params['order_column']) : 1;
    $orderDir = isset($params['order_dir']) && strtolower($params['order_dir']) === 'desc' ? 'DESC' : 'ASC';

    // Define sortable columns
    $columns = [
        0 => 'u.id',
        1 => 'u.first_name',
        2 => 'u.email',
        3 => 'r.name',
        4 => 'u.status'
    ];
    $orderBy = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'u.first_name';

    // Base query
    $whereClauses = ["u.deleted_at IS NULL"];
    $bindParams = [];
    $bindTypes = "";

    // Search filter
    if (!empty($search)) {
        $whereClauses[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?)";
        $searchTerm = "%$search%";
        array_push($bindParams, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $bindTypes .= "ssss";
    }

    // Status filter
    if (!empty($status)) {
        $whereClauses[] = "u.status = ?";
        $bindParams[] = $status;
        $bindTypes .= "s";
    }

    // Role filter
    if ($roleId > 0) {
        $whereClauses[] = "u.role_id = ?";
        $bindParams[] = $roleId;
        $bindTypes .= "i";
    }

    // Department filter
    if ($departmentId > 0) {
        $whereClauses[] = "u.department_id = ?";
        $bindParams[] = $departmentId;
        $bindTypes .= "i";
    }

    $whereSql = " WHERE " . implode(" AND ", $whereClauses);

    // Get Total Records (without filtering)
    $totalRecordsResult = $conn->query("SELECT COUNT(*) as count FROM users WHERE deleted_at IS NULL");
    $totalRecords = $totalRecordsResult->fetch_assoc()['count'];

    // Get Filtered Records count
    $filteredRecordsSql = "SELECT COUNT(*) as count FROM users u LEFT JOIN roles r ON u.role_id = r.id" . $whereSql;
    $stmtFiltered = $conn->prepare($filteredRecordsSql);
    if (!empty($bindParams)) {
        $stmtFiltered->bind_param($bindTypes, ...$bindParams);
    }
    $stmtFiltered->execute();
    $filteredRecords = $stmtFiltered->get_result()->fetch_assoc()['count'];
    $stmtFiltered->close();

    // Get Data
    $dataSql = "SELECT u.id, u.first_name, u.last_name, u.username, u.email, u.status, u.avatar_path, r.name as role_name 
                FROM users u 
                LEFT JOIN roles r ON u.role_id = r.id" . 
                $whereSql . " ORDER BY $orderBy $orderDir";
    
    if ($length != -1) {
        $dataSql .= " LIMIT ?, ?";
        $bindParams[] = $start;
        $bindParams[] = $length;
        $bindTypes .= "ii";
    }

    $stmtData = $conn->prepare($dataSql);
    if (!empty($bindParams)) {
        $stmtData->bind_param($bindTypes, ...$bindParams);
    }
    $stmtData->execute();
    $result = $stmtData->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmtData->close();
    $conn->close();

    return [
        "draw" => $draw,
        "recordsTotal" => $totalRecords,
        "recordsFiltered" => $filteredRecords,
        "data" => $users
    ];
}

/**
 * Get all users with their role name
 */
function getAllUsersWithRoles() {
    $conn = getDBConnection();
    
    $sql = "SELECT u.id, u.first_name, u.last_name, u.username, u.email, u.status, u.avatar_path, r.name as role_name
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE u.deleted_at IS NULL
            ORDER BY u.first_name, u.last_name";
    
    $result = $conn->query($sql);
    
    $users = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    
    $conn->close();
    return $users;
}

/**
 * Create a new user
 */
function createUser($data) {
    $conn = getDBConnection();
    
    $firstName = sanitizeInput($data['first_name'], 'string');
    $middleName = sanitizeInput($data['middle_name'] ?? '', 'string');
    $lastName = sanitizeInput($data['last_name'], 'string');
    $email = sanitizeInput($data['email'], 'string');
    $username = sanitizeInput($data['username'], 'string');
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $status = sanitizeInput($data['status'] ?? 'active', 'string');
    $roleId = sanitizeInput($data['role_id'] ?? 0, 'int');
    $departmentId = sanitizeInput($data['department_id'] ?? null, 'int') ?: null;
    $userType = sanitizeInput($data['user_type'] ?? 'admin', 'string'); // Assuming admin as default for this panel
    $phone = sanitizeInput($data['phone'] ?? '', 'string');
    
    $stmt = $conn->prepare("INSERT INTO users (first_name, middle_name, last_name, email, username, password_hash, status, role_id, department_id, user_type, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        error_log("User Model Prep Error: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $stmt->bind_param("sssssssiiss", $firstName, $middleName, $lastName, $email, $username, $password, $status, $roleId, $departmentId, $userType, $phone);
    if ($stmt->execute()) {
        $userId = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $userId;
    } else {
        $error = $stmt->error;
        error_log("User Model Execute Error: " . $error);
        $stmt->close();
        $conn->close();
        return ['error' => $error];
    }
}

/**
 * Update user details
 */
function updateUser($id, $data) {
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    $firstName = sanitizeInput($data['first_name'], 'string');
    $middleName = sanitizeInput($data['middle_name'] ?? '', 'string');
    $lastName = sanitizeInput($data['last_name'], 'string');
    $email = sanitizeInput($data['email'], 'string');
    $username = sanitizeInput($data['username'], 'string');
    $status = sanitizeInput($data['status'], 'string');
    $roleId = sanitizeInput($data['role_id'] ?? 0, 'int');
    $departmentId = sanitizeInput($data['department_id'] ?? null, 'int') ?: null;
    $phone = sanitizeInput($data['phone'] ?? '', 'string');
    
    // Update user record
    $sql = "UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, email = ?, username = ?, status = ?, role_id = ?, department_id = ?, phone = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("User Model Update Prep Error: " . $conn->error);
        $conn->close();
        return false;
    }

    $stmt->bind_param("ssssssiisi", $firstName, $middleName, $lastName, $email, $username, $status, $roleId, $departmentId, $phone, $id);
    $result = $stmt->execute();
    
    if (!$result) {
        error_log("User Model Update Execute Error: " . $stmt->error);
    }

    // Handle password update if provided
    if ($result && !empty($data['password'])) {
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmtPass = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmtPass->bind_param("si", $password, $id);
        $stmtPass->execute();
        $stmtPass->close();
    }
    
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Update user password only
 */
function updatePassword($id, $newPassword) {
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    $password = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
    if (!$stmt) {
        error_log("User Model Password Update Prep Error: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $stmt->bind_param("si", $password, $id);
    $result = $stmt->execute();
    
    if (!$result) {
        error_log("User Model Password Update Execute Error: " . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    return $result;
}



/**
 * Delete user (soft delete)
 */
function deleteUser($id) {
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    
    $stmt = $conn->prepare("UPDATE users SET deleted_at = NOW(), status = 'archived' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Check if email exists
 */
function checkEmailExists($email, $excludeId = null) {
    $conn = getDBConnection();
    $email = sanitizeInput($email, 'string');
    
    $sql = "SELECT id FROM users WHERE email = ?";
    if ($excludeId !== null) {
        $sql .= " AND id != ?";
    }
    
    $stmt = $conn->prepare($sql);
    if ($excludeId !== null) {
        $excludeId = sanitizeInput($excludeId, 'int');
        $stmt->bind_param("si", $email, $excludeId);
    } else {
        $stmt->bind_param("s", $email);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    
    $stmt->close();
    $conn->close();
    return $exists;
}

/**
 * Check if username exists
 */
function checkUsernameExists($username, $excludeId = null) {
    $conn = getDBConnection();
    $username = sanitizeInput($username, 'string');
    
    $sql = "SELECT id FROM users WHERE username = ?";
    if ($excludeId !== null) {
        $sql .= " AND id != ?";
    }
    
    $stmt = $conn->prepare($sql);
    if ($excludeId !== null) {
        $excludeId = sanitizeInput($excludeId, 'int');
        $stmt->bind_param("si", $username, $excludeId);
    } else {
        $stmt->bind_param("s", $username);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    
    $stmt->close();
    $conn->close();
    return $exists;
}
