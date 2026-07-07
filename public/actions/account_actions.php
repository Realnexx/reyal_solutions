<?php
require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Must be logged in as customer
if (!isLoggedIn() || !isset($_SESSION['user_role']) || strtolower($_SESSION['user_role']) !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = sanitizeInput($_POST['action'] ?? '');

$conn = getDBConnection();

// ─── Update Profile ────────────────────────────────────────────────────────
if ($action === 'update_profile') {
    $firstName   = sanitizeInput($_POST['first_name'] ?? '');
    $lastName    = sanitizeInput($_POST['last_name'] ?? '');
    $phone       = sanitizeInput($_POST['phone'] ?? '');
    $newPass     = $_POST['new_password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    if (empty($firstName) || empty($lastName)) {
        echo json_encode(['success' => false, 'message' => 'First Name and Last Name are required.']);
        exit;
    }

    if (!empty($newPass)) {
        $minLen = (int)getSystemSetting('password_min_length', '8');
        if (strlen($newPass) < $minLen) {
            echo json_encode(['success' => false, 'message' => "Password must be at least {$minLen} characters long."]);
            exit;
        }
        
        $requireComplexity = (getSystemSetting('password_complexity', '1') === '1');
        if ($requireComplexity) {
            if (!preg_match('/[A-Z]/', $newPass)) {
                echo json_encode(['success' => false, 'message' => 'Password must contain at least one uppercase letter.']);
                exit;
            }
            if (!preg_match('/[a-z]/', $newPass)) {
                echo json_encode(['success' => false, 'message' => 'Password must contain at least one lowercase letter.']);
                exit;
            }
            if (!preg_match('/[0-9]/', $newPass)) {
                echo json_encode(['success' => false, 'message' => 'Password must contain at least one number.']);
                exit;
            }
            if (!preg_match('/[^A-Za-z0-9]/', $newPass)) {
                echo json_encode(['success' => false, 'message' => 'Password must contain at least one special character.']);
                exit;
            }
        }
        
        if ($newPass !== $confirmPass) {
            echo json_encode(['success' => false, 'message' => 'New passwords do not match.']);
            exit;
        }
    }

    // Handle avatar upload (if included in the same request)
    $newAvatarPath = null;
    if (!empty($_FILES['avatar']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize      = 2 * 1024 * 1024; // 2MB
        $fileType     = mime_content_type($_FILES['avatar']['tmp_name']);
        $fileSize     = $_FILES['avatar']['size'];
        $fileExt      = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.']);
            exit;
        }
        if ($fileSize > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'File too large. Maximum size is 2MB.']);
            exit;
        }

        $uploadDir = __DIR__ . '/../../assets/uploads/avatars/';
        $fileName  = 'avatar_' . $userId . '_' . time() . '.' . $fileExt;

        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName)) {
            echo json_encode(['success' => false, 'message' => 'Failed to save avatar. Please try again.']);
            exit;
        }

        $newAvatarPath = 'assets/uploads/avatars/' . $fileName;
    }

    // Build and run the appropriate UPDATE query
    if ($newAvatarPath && !empty($newPass)) {
        $hash  = password_hash($newPass, PASSWORD_BCRYPT);
        $stmt  = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, password_hash=?, avatar_path=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("sssssi", $firstName, $lastName, $phone, $hash, $newAvatarPath, $userId);
    } elseif ($newAvatarPath) {
        $stmt  = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, avatar_path=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("ssssi", $firstName, $lastName, $phone, $newAvatarPath, $userId);
    } elseif (!empty($newPass)) {
        $hash  = password_hash($newPass, PASSWORD_BCRYPT);
        $stmt  = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, password_hash=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("ssssi", $firstName, $lastName, $phone, $hash, $userId);
    } else {
        $stmt  = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("sssi", $firstName, $lastName, $phone, $userId);
    }

    if ($stmt->execute()) {
        $response = ['success' => true, 'message' => 'Account updated successfully!'];
        if ($newAvatarPath) {
            $response['avatar_url'] = '../' . $newAvatarPath;
        }
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }
    $stmt->close();

// ─── Avatar Only Upload ────────────────────────────────────────────────────
} elseif ($action === 'upload_avatar') {
    if (empty($_FILES['avatar']['name'])) {
        echo json_encode(['success' => false, 'message' => 'No file uploaded.']);
        exit;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize      = 2 * 1024 * 1024;
    $fileType     = mime_content_type($_FILES['avatar']['tmp_name']);
    $fileSize     = $_FILES['avatar']['size'];
    $fileExt      = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.']);
        exit;
    }
    if ($fileSize > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum size is 2MB.']);
        exit;
    }

    $uploadDir = __DIR__ . '/../../assets/uploads/avatars/';
    $fileName  = 'avatar_' . $userId . '_' . time() . '.' . $fileExt;

    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName)) {
        echo json_encode(['success' => false, 'message' => 'Failed to save avatar.']);
        exit;
    }

    $avatarPath = 'assets/uploads/avatars/' . $fileName;
    $stmt = $conn->prepare("UPDATE users SET avatar_path=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param("si", $avatarPath, $userId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Profile picture updated!', 'avatar_url' => '../' . $avatarPath]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update database.']);
    }
    $stmt->close();

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}

$conn->close();
