<?php
require 'core/config/database.php';
$conn = getDBConnection();

$name = "Test User Quote";
$email = "testquote_" . rand(100, 999) . "@example.com";
$service = "software";
$message = "Test project outline message.";

// Split full name
$parts = explode(' ', $name, 2);
$firstName = trim($parts[0]);
$lastName = isset($parts[1]) ? trim($parts[1]) : '';
if (empty($lastName)) {
    $lastName = 'Customer';
}

$conn->begin_transaction();

try {
    // 1. Insert into leads
    $notes = "Interested Service: " . $service . "\nProject Outline: " . $message;
    $stmtLead = $conn->prepare("INSERT INTO leads (first_name, last_name, email, status, priority, notes, created_at, updated_at) VALUES (?, ?, ?, 'new', 'medium', ?, NOW(), NOW())");
    
    if (!$stmtLead) {
        throw new Exception("Leads prep failed: " . $conn->error);
    }
    
    $stmtLead->bind_param("ssss", $firstName, $lastName, $email, $notes);
    if (!$stmtLead->execute()) {
        throw new Exception("Leads insert failed: " . $stmtLead->error);
    }
    $leadId = $conn->insert_id;
    $stmtLead->close();
    echo "Lead inserted successfully with ID: $leadId\n";

    // 2. Generate unique username
    $baseUsername = strtolower(explode('@', $email)[0]);
    $baseUsername = preg_replace('/[^a-z0-9_]/', '', $baseUsername);
    if (empty($baseUsername)) {
        $baseUsername = 'user';
    }
    $username = $baseUsername;
    
    $isUnique = false;
    $counter = 0;
    while (!$isUnique) {
        $stmtUserCheck = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $testUsername = ($counter === 0) ? $username : $username . $counter;
        $stmtUserCheck->bind_param("s", $testUsername);
        $stmtUserCheck->execute();
        $resUserCheck = $stmtUserCheck->get_result();
        if ($resUserCheck->num_rows === 0) {
            $username = $testUsername;
            $isUnique = true;
        } else {
            $counter++;
        }
        $stmtUserCheck->close();
    }
    echo "Generated unique username: $username\n";

    // 3. Generate temp password and insert user
    $tempPassword = "Reyal" . rand(1000, 9999);
    $passwordHash = password_hash($tempPassword, PASSWORD_DEFAULT);
    
    $stmtUser = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password_hash, user_type, role_id, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'client', 16, 'active', NOW(), NOW())");
    
    if (!$stmtUser) {
        throw new Exception("User prep failed: " . $conn->error);
    }
    
    $stmtUser->bind_param("sssss", $firstName, $lastName, $email, $username, $passwordHash);
    if (!$stmtUser->execute()) {
        throw new Exception("User insert failed: " . $stmtUser->error);
    }
    $userId = $conn->insert_id;
    $stmtUser->close();
    echo "User inserted successfully with ID: $userId\n";

    $conn->commit();
    echo "Transaction committed successfully! All queries completed.\n";

} catch (Exception $e) {
    $conn->rollback();
    echo "Transaction rolled back! Error: " . $e->getMessage() . "\n";
} finally {
    $conn->close();
}
