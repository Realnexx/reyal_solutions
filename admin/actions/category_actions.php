<?php
// Category-specific actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/category_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Category action received: ' . $action);

if ($action === 'create_category') {
    if (!hasPermission('categories.create')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    error_log('Create category: Processing request');
    
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');
    
    // Ensure status is not empty, default to 'active' if it is
    if (empty($status)) {
        $status = 'active';
    }
    
    error_log("Create category: Received data - Name: $name, Status: $status");
    
    // Validate required fields
    if (empty($name)) {
        error_log('Create category: Category name is required');
        echo json_encode(['success' => false, 'message' => 'Category name is required']);
        exit;
    }
    
    // Create category
    $result = createCategory($name, $description, $status);
    
    if ($result) {
        $userId = $_SESSION['user_id'] ?? 0;
        addAuditLog($userId, 'create', 'categories', $result, "Created new category: $name");
        error_log("Create category: Successfully created category with ID: $result");
        echo json_encode(['success' => true, 'message' => 'Category created successfully', 'id' => $result]);
    } else {
        error_log('Create category: Failed to create category');
        echo json_encode(['success' => false, 'message' => 'Failed to create category']);
    }
} elseif ($action === 'get_category') {
    if (!hasPermission('categories.view')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
        exit;
    }
    
    $category = getCategoryById($id);
    
    if ($category) {
        echo json_encode(['success' => true, 'category' => $category]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Category not found']);
    }
} elseif ($action === 'update_category') {
    if (!hasPermission('categories.edit')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');
    
    // Ensure status is not empty, default to 'active' if it is
    if (empty($status)) {
        $status = 'active';
    }
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
        exit;
    }
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Category name is required']);
        exit;
    }
    
    $result = updateCategory($id, $name, $description, $status);
    
    if ($result) {
        $userId = $_SESSION['user_id'] ?? 0;
        addAuditLog($userId, 'update', 'categories', $id, "Updated category: $name");
        echo json_encode(['success' => true, 'message' => 'Category updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update category']);
    }
} elseif ($action === 'restore_category') {
    if (!hasPermission('categories.restore')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
        exit;
    }
    
    $result = restoreCategory($id);
    
    if ($result) {
        $userId = $_SESSION['user_id'] ?? 0;
        $category = getCategoryById($id, true);
        $catName = $category['name'] ?? 'ID: '.$id;
        addAuditLog($userId, 'restore', 'categories', $id, "Restored category: $catName");
        echo json_encode(['success' => true, 'message' => 'Category restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore category']);
    }
} elseif ($action === 'hard_delete_category') {
    if (!hasPermission('categories.force_delete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
        exit;
    }
    
    $result = hardDeleteCategory($id);
    
    if ($result) {
        $userId = $_SESSION['user_id'] ?? 0;
        addAuditLog($userId, 'hard_delete', 'categories', $id, "Permanently deleted category ID: $id");
        echo json_encode(['success' => true, 'message' => 'Category permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete category']);
    }
} elseif ($action === 'delete_category') {
    if (!hasPermission('categories.delete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
        exit;
    }
    
    $result = deleteCategory($id);
    
    if ($result) {
        $userId = $_SESSION['user_id'] ?? 0;
        $category = getCategoryById($id, true);
        $catName = $category['name'] ?? 'ID: '.$id;
        addAuditLog($userId, 'delete', 'categories', $id, "Deleted category: $catName");
        echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete category']);
    }
} else {
    // Unknown action
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
?>