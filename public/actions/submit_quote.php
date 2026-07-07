<?php
header('Content-Type: application/json');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

// Read inputs
$firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$middleName = isset($_POST['middle_name']) ? trim($_POST['middle_name']) : '';
$lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$customFeature = isset($_POST['custom_feature']) ? trim($_POST['custom_feature']) : '';

// Validation
if (empty($firstName) || empty($lastName) || empty($email) || empty($service)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields (First Name, Last Name, Email, Service).']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address format.']);
    exit();
}

// For leads table (no middle name column), combine first and middle names
$firstNameLead = $firstName;
if (!empty($middleName)) {
    $firstNameLead .= ' ' . $middleName;
}

$conn = getDBConnection();

// Set autocommit to off and begin transaction
$conn->begin_transaction();

try {
    // 1. Insert into leads table
    $notes = "Interested Service: " . $service . "\nProject Outline: " . $message;
    $stmtLead = $conn->prepare("INSERT INTO leads (first_name, last_name, email, status, priority, notes, created_at, updated_at) VALUES (?, ?, ?, 'new', 'medium', ?, NOW(), NOW())");
    
    if (!$stmtLead) {
        throw new Exception("Failed to prepare leads query: " . $conn->error);
    }
    
    $stmtLead->bind_param("ssss", $firstNameLead, $lastName, $email, $notes);
    if (!$stmtLead->execute()) {
        throw new Exception("Failed to insert lead: " . $stmtLead->error);
    }
    $leadId = $conn->insert_id;
    $stmtLead->close();

    // 1.5. If a custom feature is specified, insert it into features table automatically
    if (!empty($customFeature)) {
        $stmtFeat = $conn->prepare("INSERT IGNORE INTO features (name, is_active, created_at) VALUES (?, 1, NOW())");
        if ($stmtFeat) {
            $stmtFeat->bind_param("s", $customFeature);
            $stmtFeat->execute();
            $stmtFeat->close();
        }
    }

    // 2. Check if a user with this email already exists
    $stmtCheck = $conn->prepare("SELECT id, username FROM users WHERE email = ? LIMIT 1");
    if (!$stmtCheck) {
        throw new Exception("Failed to prepare user check query: " . $conn->error);
    }
    $stmtCheck->bind_param("s", $email);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();
    
    $userCreated = false;
    $username = '';
    $tempPassword = '';
    
    if ($resCheck && $resCheck->num_rows > 0) {
        // User already exists
        $userRow = $resCheck->fetch_assoc();
        $userId = $userRow['id'];
        $username = $userRow['username'];
        $stmtCheck->close();
    } else {
        $stmtCheck->close();
        
        // Generate a unique username
        $baseUsername = strtolower(explode('@', $email)[0]);
        $baseUsername = preg_replace('/[^a-z0-9_]/', '', $baseUsername);
        if (empty($baseUsername)) {
            $baseUsername = 'user';
        }
        $username = $baseUsername;
        
        // Loop to ensure username is unique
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
        
        // Generate temporary password
        $tempPassword = "Reyal" . rand(1000, 9999);
        $passwordHash = password_hash($tempPassword, PASSWORD_DEFAULT);
        
        // Insert new user into users table
        // role_id = 16 (customer), user_type = 'client'
        $stmtUser = $conn->prepare("INSERT INTO users (first_name, middle_name, last_name, email, username, password_hash, user_type, role_id, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'client', 16, 'active', NOW(), NOW())");
        
        if (!$stmtUser) {
            throw new Exception("Failed to prepare user insertion query: " . $conn->error);
        }
        
        $stmtUser->bind_param("ssssss", $firstName, $middleName, $lastName, $email, $username, $passwordHash);
        if (!$stmtUser->execute()) {
            throw new Exception("Failed to create user account: " . $stmtUser->error);
        }
        $userId = $conn->insert_id;
        $stmtUser->close();
        
        $userCreated = true;
    }

    // 3. Connect lead to client/user if needed by updating client_id or leaving notes
    // Let's update the lead's client_id if we want, or just link it.
    // In our leads table description, client_id is a foreign key to clients, not users.
    // Since client_id refers to clients, we can keep it NULL or link it.
    // Committing the transaction
    $conn->commit();
    
    // Return success details
    echo json_encode([
        'success' => true,
        'status' => 'success',
        'message' => 'Quote request received successfully!',
        'user_created' => $userCreated,
        'username' => $username,
        'temp_password' => $tempPassword,
        'credentials' => [
            'username' => $username,
            'password' => $tempPassword
        ],
        'email' => $email
    ]);

} catch (Exception $e) {
    // Rollback transaction on failure
    $conn->rollback();
    error_log("Quote Submission DB Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} finally {
    $conn->close();
}
