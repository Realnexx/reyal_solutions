<?php
require_once __DIR__ . '/../../models/user_model.php';

$data = [
    'first_name' => 'Test',
    'middle_name' => '',
    'last_name' => 'User',
    'email' => 'test' . time() . '@example.com',
    'username' => 'testuser' . time(),
    'password' => 'password123',
    'status' => 'active',
    'role_id' => 1,
    'user_type' => 'admin',
    'phone' => '123456789'
];

$conn = getDBConnection();
$stmt = $conn->prepare("INSERT INTO users (first_name, middle_name, last_name, email, username, password_hash, status, role_id, user_type, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    echo "Prep Error: " . $conn->error;
} else {
    $p = password_hash('password123', PASSWORD_DEFAULT);
    $roleId = 1;
    $s1="Test"; $s2=""; $s3="User"; $s4=$data['email']; $s5=$data['username']; $s6=$p; $s7="active"; $s8=1; $s9="admin"; $s10="123456789";
    $stmt->bind_param("sssssssiss", $s1, $s2, $s3, $s4, $s5, $s6, $s7, $s8, $s9, $s10);
    if (!$stmt->execute()) {
        echo "Execute Error: " . $stmt->error;
    } else {
        echo "Success: insert id " . $conn->insert_id;
    }
}
