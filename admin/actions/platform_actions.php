<?php
// Admin-only actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/platform_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Admin action received: ' . $action);

if ($action === 'create_platform') {

    
    error_log('Create platform: Processing request');
    
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'manual', 'string');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $rulesNotes = sanitizeInput($_POST['rules_notes'] ?? '', 'string');
    
    // Ensure status is not empty, default to 'manual' if it is
    if (empty($status)) {
        $status = 'manual';
    }
    
    error_log("Create platform: Received data - Name: $name, Status: $status, Rate: $commissionRate");
    
    // Validate required fields
    if (empty($name)) {
        error_log('Create platform: Platform name is required');
        echo json_encode(['success' => false, 'message' => 'Platform name is required']);
        exit;
    }
    
    // Create platform
    $result = createPlatform($name, $status, $commissionRate, $rulesNotes);
    
    if ($result) {
        error_log("Create platform: Successfully created platform with ID: $result");
        echo json_encode(['success' => true, 'message' => 'Platform created successfully', 'id' => $result]);
    } else {
        error_log('Create platform: Failed to create platform');
        echo json_encode(['success' => false, 'message' => 'Failed to create platform']);
    }
} elseif ($action === 'get_platform') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }
    
    $platform = getPlatformById($id);
    
    if ($platform) {
        echo json_encode(['success' => true, 'platform' => $platform]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Platform not found']);
    }
} elseif ($action === 'update_platform') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'manual', 'string');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $rulesNotes = sanitizeInput($_POST['rules_notes'] ?? '', 'string');
    
    // Ensure status is not empty, default to 'manual' if it is
    if (empty($status)) {
        $status = 'manual';
    }
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Platform name is required']);
        exit;
    }
    
    $result = updatePlatform($id, $name, $status, $commissionRate, $rulesNotes);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update platform']);
    }
} elseif ($action === 'restore_platform') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }
    
    $result = restorePlatform($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore platform']);
    }
} elseif ($action === 'hard_delete_platform') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }
    
    $result = hardDeletePlatform($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete platform']);
    }
} elseif ($action === 'delete_platform') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid platform ID']);
        exit;
    }
    
    $result = deletePlatform($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Platform deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete platform. Please check error logs for details.']);
    }
}
else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}