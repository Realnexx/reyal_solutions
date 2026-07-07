<?php
require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

// Automatically handle unauthenticated users
requireLogin();

// Optionally fetch the user's role and bind it to a common variable
$userRole = $_SESSION['user_role'] ?? 'user';
?>
