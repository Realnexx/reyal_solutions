<?php
require_once dirname(__DIR__) . '/core/config/database.php';

/**
 * Get all pages
 */
function getAllPages() {
    $conn = getDBConnection();
    
    $sql = "SELECT p.*, u.first_name, u.last_name, u.username 
            FROM pages p 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.is_deleted = 0
            ORDER BY p.name";
    $result = $conn->query($sql);
    
    $pages = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pages[] = $row;
        }
    }
    
    $conn->close();
    return $pages;
}

/**
 * Get page by ID
 */
function getPageById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT p.*, u.first_name, u.last_name, u.username 
                           FROM pages p 
                           LEFT JOIN users u ON p.user_id = u.id 
                           WHERE p.id = ? AND p.is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $page = null;
    if ($result && $result->num_rows > 0) {
        $page = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $page;
}

/**
 * Create a new page
 */
function createPage($name, $description, $userId, $status) {
    // Sanitize inputs
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $userId = sanitizeInput($userId, 'int');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO pages (name, description, user_id, status, created_at) VALUES (?, ?, ?, ?, NOW())");
    
    if (!$stmt) {
        error_log("Pages model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("ssis", $name, $description, $userId, $status);
    
    if (!$bind_result) {
        error_log("Pages model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Pages model: Execute failed: " . $stmt->error);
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
 * Update an existing page
 */
function updatePage($id, $name, $description, $userId, $status) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $userId = sanitizeInput($userId, 'int');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE pages SET name = ?, description = ?, user_id = ?, status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("ssisi", $name, $description, $userId, $status, $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Delete a page (soft delete)
 */
function deletePage($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE pages SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a page (hard delete)
 */
function hardDeletePage($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM pages WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Restore a soft deleted page
 */
function restorePage($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE pages SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Get all users for page author selection
 */
function getAllUsersForPageAuthor() {
    $conn = getDBConnection();
    
    $sql = "SELECT id, first_name, last_name, username FROM users WHERE status = 'active' ORDER BY first_name, last_name";
    $result = $conn->query($sql);
    
    $users = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    
    $conn->close();
    return $users;
}
?>