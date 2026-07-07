<?php
// Admin-only actions for AJAX

require_once '../../core/auth/auth.php';
require_once '../../models/user_model.php';
//require_once '../../models/department_model.php';

// Set content type to JSON
header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Admin action received: ' . $action);
if ($action === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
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
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login successful',
                'role' => $userRole,
                'role_id' => $user['role_id']
            ]);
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
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

