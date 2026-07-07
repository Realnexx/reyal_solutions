<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all departments
 */
function getAllDepartments() {
    $conn = getDBConnection();
    
    $sql = "SELECT d.*, u.first_name, u.last_name, u.username 
            FROM departments d 
            LEFT JOIN users u ON d.head_user_id = u.id 
            WHERE d.is_deleted = 0
            ORDER BY d.name";
    $result = $conn->query($sql);
    
    $departments = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $departments[] = $row;
        }
    }
    
    $conn->close();
    return $departments;
}

/**
 * Get department by ID
 */
function getDepartmentById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT d.*, u.first_name, u.last_name, u.username 
                           FROM departments d 
                           LEFT JOIN users u ON d.head_user_id = u.id 
                           WHERE d.id = ? AND d.is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $department = null;
    if ($result && $result->num_rows > 0) {
        $department = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $department;
}

/**
 * Create a new department
 */
function createDepartment($name, $description, $headUserId, $employeeCount, $status) {
    // Sanitize inputs
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $headUserId = sanitizeInput($headUserId, 'int');
    $employeeCount = sanitizeInput($employeeCount, 'int');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO departments (name, description, head_user_id, employee_count, status) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        error_log("Department model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("sssis", $name, $description, $headUserId, $employeeCount, $status);
    
    if (!$bind_result) {
        error_log("Department model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        error_log("Department model: Execute failed: " . $stmt->error);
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
 * Update an existing department
 */
function updateDepartment($id, $name, $description, $headUserId, $employeeCount, $status) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $headUserId = sanitizeInput($headUserId, 'int');
    $employeeCount = sanitizeInput($employeeCount, 'int');
    $status = sanitizeInput($status, 'string');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE departments SET name = ?, description = ?, head_user_id = ?, employee_count = ?, status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("ssiisi", $name, $description, $headUserId, $employeeCount, $status, $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Delete a department
 */
function deleteDepartment($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE departments SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a department (hard delete)
 */
function hardDeleteDepartment($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Restore a soft deleted department
 */
function restoreDepartment($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE departments SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Get all users for department head selection
 */
function getAllUsersForDepartmentHead() {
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