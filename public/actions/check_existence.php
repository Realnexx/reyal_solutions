<?php
header('Content-Type: application/json');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['exists' => false, 'message' => 'Invalid request method.']);
    exit();
}

$type = isset($_POST['type']) ? trim($_POST['type']) : '';
$conn = getDBConnection();

try {
    if ($type === 'fullname') {
        $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
        $middleName = isset($_POST['middle_name']) ? trim($_POST['middle_name']) : '';
        $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';

        if (empty($firstName) || empty($lastName)) {
            echo json_encode(['exists' => false]);
            exit();
        }

        $stmt = $conn->prepare("SELECT id FROM users WHERE first_name = ? AND IFNULL(middle_name, '') = ? AND last_name = ? LIMIT 1");
        $stmt->bind_param("sss", $firstName, $middleName, $lastName);
        $stmt->execute();
        $res = $stmt->get_result();
        $exists = ($res && $res->num_rows > 0);
        $stmt->close();

        echo json_encode([
            'exists' => $exists,
            'message' => $exists ? 'A client with this name already exists.' : 'Name is available.'
        ]);

    } else if ($type === 'email') {
        $email = isset($_POST['value']) ? trim($_POST['value']) : '';
        if (empty($email)) {
            echo json_encode(['exists' => false]);
            exit();
        }

        // Check in users
        $stmtUsers = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmtUsers->bind_param("s", $email);
        $stmtUsers->execute();
        $resUsers = $stmtUsers->get_result();
        $existsUsers = ($resUsers && $resUsers->num_rows > 0);
        $stmtUsers->close();

        // Check in leads
        $stmtLeads = $conn->prepare("SELECT id FROM leads WHERE email = ? LIMIT 1");
        $stmtLeads->bind_param("s", $email);
        $stmtLeads->execute();
        $resLeads = $stmtLeads->get_result();
        $existsLeads = ($resLeads && $resLeads->num_rows > 0);
        $stmtLeads->close();

        $exists = ($existsUsers || $existsLeads);
        echo json_encode([
            'exists' => $exists,
            'message' => $exists ? 'This email address is already registered.' : 'This email address is available.'
        ]);

    } else if ($type === 'phone') {
        $phone = isset($_POST['value']) ? trim($_POST['value']) : '';
        if (empty($phone)) {
            echo json_encode(['exists' => false]);
            exit();
        }

        // Check in users
        $stmtUsers = $conn->prepare("SELECT id FROM users WHERE phone = ? LIMIT 1");
        $stmtUsers->bind_param("s", $phone);
        $stmtUsers->execute();
        $resUsers = $stmtUsers->get_result();
        $existsUsers = ($resUsers && $resUsers->num_rows > 0);
        $stmtUsers->close();

        // Check in leads
        $stmtLeads = $conn->prepare("SELECT id FROM leads WHERE phone = ? LIMIT 1");
        $stmtLeads->bind_param("s", $phone);
        $stmtLeads->execute();
        $resLeads = $stmtLeads->get_result();
        $existsLeads = ($resLeads && $resLeads->num_rows > 0);
        $stmtLeads->close();

        $exists = ($existsUsers || $existsLeads);
        echo json_encode([
            'exists' => $exists,
            'message' => $exists ? 'This phone number is already registered.' : 'This phone number is available.'
        ]);


    } else {
        echo json_encode(['exists' => false, 'message' => 'Unknown check type.']);
    }
} catch (Exception $e) {
    echo json_encode(['exists' => false, 'message' => 'Error: ' . $e->getMessage()]);
} finally {
    $conn->close();
}
