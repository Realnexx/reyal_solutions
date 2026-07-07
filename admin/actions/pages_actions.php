<?php
require_once '../components/auth_check_api.php';
require_once '../../models/pages_model.php';
require_once '../../models/user_model.php';
require_once '../../core/helpers/functions.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get action from POST data
$action = isset($_POST['action']) ? $_POST['action'] : '';

try {
    switch ($action) {
        case 'create_page':
            createPageAction();
            break;
        case 'get_page':
            getPageAction();
            break;
        case 'update_page':
            updatePageAction();
            break;
        case 'delete_page':
            deletePageAction();
            break;
        case 'restore_page':
            restorePageAction();
            break;
        case 'hard_delete_page':
            hardDeletePageAction();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit;
    }
} catch (Exception $e) {
    error_log('Pages Actions Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing your request']);
}

function createPageAction() {
    if (!hasPermission('pages.create')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }
    
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $status = isset($_POST['status']) ? trim($_POST['status']) : 'active';
    
    // Validation
    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Name is required']);
        return;
    }
    
    $result = createPage($name, $description, $user_id, $status);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Page created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to create page']);
    }
}

function getPageAction() {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Page ID is required']);
        return;
    }
    
    $page = getPageById($id);
    
    if ($page) {
        echo json_encode(['success' => true, 'page' => $page]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Page not found']);
    }
}

function updatePageAction() {
    if (!hasPermission('pages.edit')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $status = isset($_POST['status']) ? trim($_POST['status']) : 'active';
    
    // Validation
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Page ID is required']);
        return;
    }
    
    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Name is required']);
        return;
    }
    
    $result = updatePage($id, $name, $description, $user_id, $status);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Page updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update page']);
    }
}

function deletePageAction() {
    if (!hasPermission('pages.delete')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Page ID is required']);
        return;
    }
    
    $result = deletePage($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Page deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete page']);
    }
}

function restorePageAction() {
    if (!hasPermission('pages.restore')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Page ID is required']);
        return;
    }
    
    $result = restorePage($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Page restored successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to restore page']);
    }
}

function hardDeletePageAction() {
    if (!hasPermission('pages.force_delete')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Page ID is required']);
        return;
    }
    
    $result = hardDeletePage($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Page permanently deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete page']);
    }
}
?>