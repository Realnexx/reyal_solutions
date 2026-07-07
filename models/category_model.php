<?php
require_once __DIR__ . '/../core/config/database.php';

function getAllCategories($includeDeleted = false) {
    $conn = getDBConnection();
    
    $sql = "SELECT c.* 
            FROM categories c 
            WHERE 1=1";
    
    if (!$includeDeleted) {
        $sql .= " AND c.is_deleted = 0";
    }
    
    $sql .= " ORDER BY c.name ASC";
    
    $result = $conn->query($sql);
    $categories = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    $conn->close();
    return $categories;
}

function getCategoryById($id, $includeDeleted = false) {
    $conn = getDBConnection();
    
    $sql = "SELECT c.* 
            FROM categories c 
            WHERE c.id = ?";
    
    if (!$includeDeleted) {
        $sql .= " AND c.is_deleted = 0";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $category = $result->fetch_assoc();
    
    $conn->close();
    return $category;
}

function createCategory($name, $description, $status = 'active') {
    $conn = getDBConnection();
    
    $sql = "INSERT INTO categories (name, description, status) 
            VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $description, $status);
    
    $result = $stmt->execute();
    $insertId = $conn->insert_id;
    
    $conn->close();
    
    return $result ? $insertId : false;
}

function updateCategory($id, $name, $description, $status) {
    $conn = getDBConnection();
    
    $sql = "UPDATE categories 
            SET name = ?, description = ?, status = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $description, $status, $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function deleteCategory($id) {
    $conn = getDBConnection();
    
    $sql = "UPDATE categories 
            SET is_deleted = 1, deleted_at = CURRENT_TIMESTAMP 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function hardDeleteCategory($id) {
    $conn = getDBConnection();
    
    $sql = "DELETE FROM categories WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function restoreCategory($id) {
    $conn = getDBConnection();
    
    $sql = "UPDATE categories 
            SET is_deleted = 0, deleted_at = NULL 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function getDeletedCategories() {
    $conn = getDBConnection();
    
    $sql = "SELECT c.* 
            FROM categories c 
            WHERE c.is_deleted = 1 
            ORDER BY c.deleted_at DESC";
    
    $result = $conn->query($sql);
    $categories = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    $conn->close();
    return $categories;
}