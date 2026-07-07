<?php
require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

header('Content-Type: application/json');

$conn = getDBConnection();
$action = $_POST['action'] ?? '';

// Permission Check: View Tasks
if (!hasPermission('tasks.view')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.view permission required']);
    exit;
}

if ($action === 'create' || $action === 'quick_create') {
    if (!hasPermission('tasks.create')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.create permission required']);
        exit;
    }
    $title = sanitizeInput($_POST['title'] ?? 'New Item');
    $project = sanitizeInput($_POST['project'] ?? '');
    $assignee = sanitizeInput($_POST['assignee'] ?? '');
    $status = sanitizeInput($_POST['status'] ?? 'Working on it');
    $priority = sanitizeInput($_POST['priority'] ?? 'Medium');
    $due_date = sanitizeInput($_POST['due_date'] ?? date('Y-m-d'));
    $description = sanitizeInput($_POST['description'] ?? '');

    $stmt = $conn->prepare("INSERT INTO tasks (title, project_name, assignee_name, status, priority, due_date, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $project, $assignee, $status, $priority, $due_date, $description);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }

} elseif ($action === 'batch_delete') {
    if (!hasPermission('tasks.delete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.delete permission required']);
        exit;
    }
    $ids = $_POST['ids'] ?? [];
    if (!empty($ids) && is_array($ids)) {
        $id_list = implode(',', array_map('intval', $ids));
        $stmt = $conn->prepare("UPDATE tasks SET is_deleted = 1 WHERE id IN ($id_list)");
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No items selected']);
    }
    exit;
} elseif ($action === 'update_field') {
    if (!hasPermission('tasks.edit')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.edit permission required']);
        exit;
    }
    
    $id = intval($_POST['id']);
    $field = sanitizeInput($_POST['field']);
    $value = sanitizeInput($_POST['value']);

    // Map JS field names to DB columns
    if ($field === 'project_name') $field = 'project_name';
    if ($field === 'title') $field = 'title';
    if ($field === 'status') $field = 'status';
    if ($field === 'priority') $field = 'priority';
    if ($field === 'description') $field = 'description';
    if ($field === 'assignee_name') $field = 'assignee_name';
    if ($field === 'due_date') $field = 'due_date';
    if ($field === 'timeline') $field = 'timeline';
    if ($field === 'project_id') $field = 'project_id';

    // Special check for marking as complete
    if ($field === 'status' && $value === 'Done' && !hasPermission('tasks.complete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.complete permission required']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE tasks SET $field = ? WHERE id = ?");
    $stmt->bind_param("si", $value, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }

} elseif ($action === 'update_project') {
    if (!hasPermission('tasks.edit')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: tasks.edit permission required']);
        exit;
    }
    $id = intval($_POST['id']);
    $pid = intval($_POST['project_id']);
    $name = sanitizeInput($_POST['project_name']);

    $stmt = $conn->prepare("UPDATE tasks SET project_id = ?, project_name = ? WHERE id = ?");
    $stmt->bind_param("isi", $pid, $name, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }

} elseif ($action === 'save_update') {
    $task_id = intval($_POST['task_id']);
    $content = $_POST['content'] ?? '';
    $scheduled_at = $_POST['scheduled_at'] ?? null;
    $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    
    // Get real user data from session
    $user_id = $_SESSION['user_id'] ?? null;
    $user_name = $_SESSION['user_name'] ?? 'System User';

    $stmt = $conn->prepare("INSERT INTO task_updates (task_id, parent_id, user_id, user_name, content, scheduled_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisss", $task_id, $parent_id, $user_id, $user_name, $content, $scheduled_at);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
} elseif ($action === 'get_updates') {
    $task_id = intval($_POST['task_id']);
    $res = $conn->query("SELECT * FROM task_updates WHERE task_id = $task_id ORDER BY created_at DESC");
    if (!$res) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit();
    }
    $updates = [];
    while ($row = $res->fetch_assoc()) {
        $updates[] = $row;
    }
    echo json_encode(['success' => true, 'updates' => $updates]);
}

$conn->close();
?>
