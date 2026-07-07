<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();

require_once __DIR__ . '/../../../models/user_model.php';
require_once __DIR__ . '/../../../core/helpers/functions.php';

header('Content-Type: application/json');

// CSRF Protection
$token = $_POST['csrf_token'] ?? '';
if (empty($token) || $token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Security token mismatch. Please refresh the page and try again.']);
    exit;
}

// Basic Rate Limiting (5 second cooldown)
$lastAttempt = $_SESSION['last_signup_time'] ?? 0;
if (time() - $lastAttempt < 5) {
    echo json_encode(['success' => false, 'message' => 'Too many requests. Please wait a few seconds.']);
    exit;
}
$_SESSION['last_signup_time'] = time();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize inputs
$rules = [
    'first_name' => 'string',
    'middle_name' => 'string',
    'last_name' => 'string',
    'email' => 'email',
    'username' => 'string',
    'password' => 'string'
];
$sanitized = sanitizeInputs($_POST, $rules);

$firstName = $sanitized['first_name'] ?? '';
$middleName = $sanitized['middle_name'] ?? '';
$lastName = $sanitized['last_name'] ?? '';
$email = $sanitized['email'] ?? '';
$username = $sanitized['username'] ?? '';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Basic validation
if (empty($firstName) || empty($lastName) || empty($email) || empty($username) || empty($password) || empty($confirmPassword)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Password Match
if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long.']);
    exit;
}

if (!preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.']);
    exit;
}

// Check if email or username already exists
if (checkEmailExists($email)) {
    echo json_encode(['success' => false, 'message' => 'Email address already exists.']);
    exit;
}

if (checkUsernameExists($username)) {
    echo json_encode(['success' => false, 'message' => 'Username already exists.']);
    exit;
}

// Prepare data for createUser
$userData = [
    'first_name' => $firstName,
    'middle_name' => $middleName,
    'last_name' => $lastName,
    'email' => $email,
    'username' => $username,
    'password' => $password,
    'status' => 'active',
    'role_id' => 16, // Default role for public users (customer)
    'user_type' => 'client', // Default type for public users
    'phone' => ''
];

$result = createUser($userData);

if (is_array($result) && isset($result['error'])) {
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $result['error']]);
} elseif ($result) {
    echo json_encode(['success' => true, 'message' => 'Registration successful! You can now log in.']);
} else {
    echo json_encode(['success' => false, 'message' => 'An unexpected error occurred. Please try again later.']);
}
exit;
