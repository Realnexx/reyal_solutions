<?php
// Login / session handler

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Function to get current user info
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? 'User',
            'email' => $_SESSION['user_email'] ?? 'N/A',
            'role' => $_SESSION['user_role'] ?? 'user'
        ];
    }
    return null;
}

// Function to login user
function loginUser($userId, $userName, $userEmail, $userRole = 'user', $roleId = null) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $userName;
    $_SESSION['user_email'] = $userEmail;
    $_SESSION['user_role'] = $userRole;
    if ($roleId !== null) {
        $_SESSION['role_id'] = $roleId;
    }
    $_SESSION['login_time'] = time();
}

// Function to logout user
function logoutUser() {
    // Unset all session variables
    $_SESSION = array();
    
    // Delete the session cookie if it exists
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: ../public/login.php");
    exit();
}

// Function to check user role
function hasRole($role) {
    return isLoggedIn() && ($_SESSION['user_role'] === $role);
}

// Function to check if user has admin role
function isAdmin() {
    return hasRole('admin');
}

// Function to protect admin pages
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../public/login.php");
        exit();
    }
}

// Function to protect admin pages
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../public/login.php");
        exit();
    }
}

