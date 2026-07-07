<?php
require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // If it's an API request, return JSON
    if (!headers_sent()) {
        header('Content-Type: application/json');
    }
    echo json_encode(['success' => false, 'message' => 'Unauthorized access. Please login.']);
    exit();
}
?>
