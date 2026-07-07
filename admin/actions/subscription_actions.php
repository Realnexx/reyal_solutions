<?php
// Admin-only actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/user_model.php';
require_once '../../models/subscription_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Admin action received: ' . $action);

if ($action === 'create_subscription') {

    
    error_log('Create subscription: Processing request');
    
    $userId = sanitizeInput($_POST['user_id'] ?? $_SESSION['user_id'] ?? 0, 'int');
    $customerName = sanitizeInput($_POST['customer_name'] ?? '', 'string');
    $planId = sanitizeInput($_POST['plan_id'] ?? 0, 'int');
    $startDate = sanitizeInput($_POST['start_date'] ?? '', 'string');
    $endDate = sanitizeInput($_POST['end_date'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'pending', 'string');
    
    error_log("Create subscription: Received data - User ID: $userId, Customer: $customerName, Plan ID: $planId");
    
    // Validate required fields
    if ($userId <= 0 || empty($customerName) || $planId <= 0 || empty($startDate) || empty($endDate)) {
        error_log('Create subscription: Required fields are missing');
        echo json_encode(['success' => false, 'message' => 'User ID, customer name, plan, start date, and end date are required']);
        exit;
    }
    
    // Validate date format
    if (!validateDate($startDate) || !validateDate($endDate)) {
        error_log('Create subscription: Invalid date format');
        echo json_encode(['success' => false, 'message' => 'Invalid date format']);
        exit;
    }
    
    // Create subscription
    $result = createSubscription($userId, $customerName, $planId, $startDate, $endDate, $status);
    
    if ($result) {
        error_log("Create subscription: Successfully created subscription with ID: $result");
        echo json_encode(['success' => true, 'message' => 'Subscription created successfully', 'id' => $result]);
    } else {
        error_log('Create subscription: Failed to create subscription');
        echo json_encode(['success' => false, 'message' => 'Failed to create subscription']);
    }
} elseif ($action === 'get_subscription') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription ID']);
        exit;
    }
    
    $subscription = getSubscriptionById($id);
    
    if ($subscription) {
        echo json_encode(['success' => true, 'subscription' => $subscription]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Subscription not found']);
    }
} elseif ($action === 'update_subscription') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $userId = sanitizeInput($_POST['user_id'] ?? $_SESSION['user_id'] ?? 0, 'int');
    $customerName = sanitizeInput($_POST['customer_name'] ?? '', 'string');
    $planId = sanitizeInput($_POST['plan_id'] ?? 0, 'int');
    $startDate = sanitizeInput($_POST['start_date'] ?? '', 'string');
    $endDate = sanitizeInput($_POST['end_date'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'pending', 'string');
    
    if ($id <= 0 || $userId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription ID or user ID']);
        exit;
    }
    
    if (empty($customerName) || $planId <= 0 || empty($startDate) || empty($endDate)) {
        echo json_encode(['success' => false, 'message' => 'Customer name, plan, start date, and end date are required']);
        exit;
    }
    
    if (!validateDate($startDate) || !validateDate($endDate)) {
        echo json_encode(['success' => false, 'message' => 'Invalid date format']);
        exit;
    }
    
    $result = updateSubscription($id, $userId, $customerName, $planId, $startDate, $endDate, $status);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update subscription']);
    }
} elseif ($action === 'restore_subscription') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription ID']);
        exit;
    }
    
    $result = restoreSubscription($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore subscription']);
    }
} elseif ($action === 'hard_delete_subscription') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription ID']);
        exit;
    }
    
    $result = hardDeleteSubscription($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete subscription']);
    }
} elseif ($action === 'delete_subscription') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid subscription ID']);
        exit;
    }
    
    $result = deleteSubscription($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete subscription']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

