<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all platforms
 */
function getAllPlatforms() {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM platforms WHERE is_deleted = 0 ORDER BY name";
    $result = $conn->query($sql);
    
    $platforms = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $platforms[] = $row;
        }
    }
    
    $conn->close();
    return $platforms;
}

/**
 * Get platform by ID
 */
function getPlatformById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM platforms WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $platform = null;
    if ($result && $result->num_rows > 0) {
        $platform = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $platform;
}

/**
 * Create a new platform
 */
function createPlatform($name, $status, $commissionRate, $rulesNotes) {
    // Sanitize inputs
    $name = sanitizeInput($name, 'string');
    $status = sanitizeInput($status, 'string');
    $commissionRate = sanitizeInput($commissionRate, 'float');
    $rulesNotes = sanitizeInput($rulesNotes, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO platforms (name, status, commission_rate, rules_notes) VALUES (?, ?, ?, ?)");
    
    if (!$stmt) {
        error_log("Platform model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("ssds", $name, $status, $commissionRate, $rulesNotes);
    
    if (!$bind_result) {
        error_log("Platform model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Platform model: Execute failed: " . $stmt->error);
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
 * Update an existing platform
 */
function updatePlatform($id, $name, $status, $commissionRate, $rulesNotes) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $status = sanitizeInput($status, 'string');
    $commissionRate = sanitizeInput($commissionRate, 'float');
    $rulesNotes = sanitizeInput($rulesNotes, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE platforms SET name = ?, status = ?, commission_rate = ?, rules_notes = ?, updated_at = NOW() WHERE id = ?");
    
    if (!$stmt) {
        error_log("Platform model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("ssdsi", $name, $status, $commissionRate, $rulesNotes, $id);
    
    if (!$bind_result) {
        error_log("Platform model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Platform model: Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $stmt->close();
    $conn->close();
    
    return $execute_result;
}

/**
 * Delete a platform
 */
function deletePlatform($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE platforms SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a platform (hard delete)
 */
function hardDeletePlatform($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM platforms WHERE id = ?");
    
    if (!$stmt) {
        error_log("Platform model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("i", $id);
    
    if (!$bind_result) {
        error_log("Platform model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Platform model: Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $stmt->close();
    $conn->close();
    
    return $execute_result;
}

/**
 * Restore a soft deleted platform
 */
function restorePlatform($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE platforms SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    
    if (!$stmt) {
        error_log("Platform model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("i", $id);
    
    if (!$bind_result) {
        error_log("Platform model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Platform model: Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $stmt->close();
    $conn->close();
    
    return $execute_result;
}