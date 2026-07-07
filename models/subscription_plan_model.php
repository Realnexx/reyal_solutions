<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all subscription plans with their inclusions
 */
function getAllSubscriptionPlans() {
    $conn = getDBConnection();
    
    $sql = "SELECT sp.*, GROUP_CONCAT(pi.inclusion SEPARATOR '|') as inclusions 
            FROM subscription_plans sp 
            LEFT JOIN plan_inclusions pi ON sp.id = pi.plan_id AND pi.is_deleted = 0
            WHERE sp.is_deleted = 0
            GROUP BY sp.id
            ORDER BY sp.price";
    $result = $conn->query($sql);
    
    $plans = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $row['inclusions'] = $row['inclusions'] ? explode('|', $row['inclusions']) : [];
            $plans[] = $row;
        }
    }
    
    $conn->close();
    return $plans;
}

/**
 * Get subscription plan by ID with its inclusions
 */
function getSubscriptionPlanById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT sp.*, GROUP_CONCAT(pi.inclusion SEPARATOR '|') as inclusions 
                           FROM subscription_plans sp 
                           LEFT JOIN plan_inclusions pi ON sp.id = pi.plan_id AND pi.is_deleted = 0
                           WHERE sp.id = ? AND sp.is_deleted = 0
                           GROUP BY sp.id");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $plan = null;
    if ($result && $result->num_rows > 0) {
        $plan = $result->fetch_assoc();
        $plan['inclusions'] = $plan['inclusions'] ? explode('|', $plan['inclusions']) : [];
    }
    
    $stmt->close();
    $conn->close();
    return $plan;
}

/**
 * Get subscription plan by ID with its inclusions (including deleted)
 */
function getSubscriptionPlanByIdWithDeleted($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT sp.*, GROUP_CONCAT(pi.inclusion SEPARATOR '|') as inclusions 
                           FROM subscription_plans sp 
                           LEFT JOIN plan_inclusions pi ON sp.id = pi.plan_id AND pi.is_deleted = 0
                           WHERE sp.id = ?
                           GROUP BY sp.id");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $plan = null;
    if ($result && $result->num_rows > 0) {
        $plan = $result->fetch_assoc();
        $plan['inclusions'] = $plan['inclusions'] ? explode('|', $plan['inclusions']) : [];
    }
    
    $stmt->close();
    $conn->close();
    return $plan;
}

/**
 * Create a new subscription plan
 */
function createSubscriptionPlan($name, $price, $description) {
    // Sanitize inputs
    $name = sanitizeInput($name, 'string');
    $price = sanitizeInput($price, 'float');
    $description = sanitizeInput($description, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO subscription_plans (name, price, description) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        error_log("Subscription plan model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("sds", $name, $price, $description);
    
    if (!$bind_result) {
        error_log("Subscription plan model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Subscription plan model: Execute failed: " . $stmt->error);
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
 * Update an existing subscription plan
 */
function updateSubscriptionPlan($id, $name, $price, $description) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $price = sanitizeInput($price, 'float');
    $description = sanitizeInput($description, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscription_plans SET name = ?, price = ?, description = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("sdsi", $name, $price, $description, $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Delete a subscription plan
 */
function deleteSubscriptionPlan($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscription_plans SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a subscription plan (hard delete)
 */
function hardDeleteSubscriptionPlan($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM subscription_plans WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Restore a soft deleted subscription plan
 */
function restoreSubscriptionPlan($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE subscription_plans SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Add inclusion to a subscription plan
 */
function addPlanInclusion($planId, $inclusion) {
    // Sanitize inputs
    $planId = sanitizeInput($planId, 'int');
    $inclusion = sanitizeInput($inclusion, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO plan_inclusions (plan_id, inclusion) VALUES (?, ?)");
    
    if (!$stmt) {
        error_log("Plan inclusion model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("is", $planId, $inclusion);
    
    if (!$bind_result) {
        error_log("Plan inclusion model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Plan inclusion model: Execute failed: " . $stmt->error);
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
 * Get all inclusions for a subscription plan
 */
function getPlanInclusions($planId) {
    // Sanitize input
    $planId = sanitizeInput($planId, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM plan_inclusions WHERE plan_id = ? AND is_deleted = 0 ORDER BY inclusion");
    $stmt->bind_param("i", $planId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $inclusions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $inclusions[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    return $inclusions;
}

/**
 * Delete a plan inclusion
 */
function deletePlanInclusion($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE plan_inclusions SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}