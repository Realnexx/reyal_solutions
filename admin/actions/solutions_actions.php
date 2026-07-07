<?php
require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

header('Content-Type: application/json');

$conn = getDBConnection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Permission check: mapped to accomplishments.create
if (!hasPermission('accomplishments.create')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized: accomplishments.create permission required']);
    exit;
}

if ($action === 'get_solutions') {
    $res = $conn->query("SELECT * FROM default_solutions ORDER BY created_at DESC");
    $solutions = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $solutions[] = $row;
        }
    }
    echo json_encode(['success' => true, 'solutions' => $solutions]);
    exit;
} elseif ($action === 'add_solution') {
    $text = sanitizeInput($_POST['solution_text'] ?? '');
    if (empty($text)) {
        echo json_encode(['success' => false, 'message' => 'Solution text cannot be empty']);
        exit;
    }
    
    // Check if it's the first one, if so make it active
    $check = $conn->query("SELECT COUNT(*) as cnt FROM default_solutions");
    $row = $check->fetch_assoc();
    $isActive = ($row['cnt'] == 0) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO default_solutions (solution_text, is_active) VALUES (?, ?)");
    $stmt->bind_param("si", $text, $isActive);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
} elseif ($action === 'delete_solution') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM default_solutions WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
} elseif ($action === 'set_active') {
    $id = intval($_POST['id'] ?? 0);
    
    // Reset all to 0
    $conn->query("UPDATE default_solutions SET is_active = 0");
    
    // Set selected to 1
    $stmt = $conn->prepare("UPDATE default_solutions SET is_active = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
} elseif ($action === 'get_active') {
    $res = $conn->query("SELECT solution_text FROM default_solutions WHERE is_active = 1 LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        echo json_encode(['success' => true, 'text' => $row['solution_text']]);
    } else {
        echo json_encode(['success' => true, 'text' => '']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
$conn->close();
?>
