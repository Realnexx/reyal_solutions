<?php
// User database queries (MySQLi)

require_once __DIR__ . '/../core/config/database.php';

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
 * Get all users
 */
function getAllUsers() {
    $conn = getDBConnection();
    
    $sql = "SELECT id, first_name, last_name, username, email, status FROM users ORDER BY first_name, last_name";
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
