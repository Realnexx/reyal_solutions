<?php
require_once 'models/user_model.php';

echo "=== TESTING createUser() ===" . PHP_EOL;
$data = [
    'first_name' => 'Test',
    'middle_name' => 'Debug',
    'last_name' => 'User',
    'email' => 'testcreatedebug@mail.com',
    'username' => 'testcreatedebug',
    'password' => 'password123',
    'status' => 'active',
    'role_id' => 1,
    'phone' => '09123456789'
];

$result = createUser($data);
if ($result) {
    echo "SUCCESS! New user ID: " . $result . PHP_EOL;
    // Clean up
    $conn = getDBConnection();
    $conn->query("DELETE FROM users WHERE username = 'testcreatedebug'");
    $conn->close();
    echo "Test user cleaned up." . PHP_EOL;
} else {
    echo "FAILED - Check PHP error log." . PHP_EOL;
}
?>
