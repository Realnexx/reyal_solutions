<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all subscriptions with their plan details
 */
function getAllSubscriptions() {
    $conn = getDBConnection();
    
    $sql = "SELECT s.*, sp.name as plan_name, sp.price as plan_price, u.username as user_username, u.first_name as user_first_name, u.last_name as user_last_name
            FROM subscriptions s
            LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.is_deleted = 0 AND sp.is_deleted = 0
            ORDER BY s.customer_name";
    $result = $conn->query($sql);
    
    $subscriptions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $subscriptions[] = $row;
        }
    }
    
    $conn->close();
    return $subscriptions;
}

/**
 * Get subscription by ID with plan details
 */
function getSubscriptionById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT s.*, sp.name as plan_name, sp.price as plan_price, u.username as user_username, u.first_name as user_first_name, u.last_name as user_last_name
                           FROM subscriptions s 
                           LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
                           LEFT JOIN users u ON s.user_id = u.id
                           WHERE s.id = ? AND s.is_deleted = 0 AND sp.is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subscription = null;
    if ($result && $result->num_rows > 0) {
        $subscription = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $subscription;
}

/**
 * Create a new subscription
 */
function createSubscription($userId, $customerName, $planId, $startDate, $endDate, $status) {
    // Sanitize inputs
    $userId = sanitizeInput($userId, 'int');
    $customerName = sanitizeInput($customerName, 'string');
    $planId = sanitizeInput($planId, 'int');
    $startDate = sanitizeInput($startDate, 'string');
    $endDate = sanitizeInput($endDate, 'string');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO subscriptions (user_id, customer_name, plan_id, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        error_log("Subscription model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("isisss", $userId, $customerName, $planId, $startDate, $endDate, $status);
    
    if (!$bind_result) {
        error_log("Subscription model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Subscription model: Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $insertId = $conn->insert_id;
    
    $stmt->close();
    $conn->close();
    
    return $insertId;
}

/**
 * Update an existing subscription
 */
function updateSubscription($id, $userId, $customerName, $planId, $startDate, $endDate, $status) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $userId = sanitizeInput($userId, 'int');
    $customerName = sanitizeInput($customerName, 'string');
    $planId = sanitizeInput($planId, 'int');
    $startDate = sanitizeInput($startDate, 'string');
    $endDate = sanitizeInput($endDate, 'string');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscriptions SET user_id = ?, customer_name = ?, plan_id = ?, start_date = ?, end_date = ?, status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("isisssi", $userId, $customerName, $planId, $startDate, $endDate, $status, $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Delete a subscription
 */
function deleteSubscription($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscriptions SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a subscription (hard delete)
 */
function hardDeleteSubscription($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM subscriptions WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Restore a soft deleted subscription
 */
function restoreSubscription($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscriptions SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}