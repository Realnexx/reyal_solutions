<?php
require_once __DIR__ . '/../core/config/database.php';

function getAllAccomplishments($includeDeleted = false) {
    $conn = getDBConnection();
    
    $sql = "SELECT a.*, p.name as project_name
            FROM accomplishments a 
            LEFT JOIN projects p ON a.project_id = p.id
            WHERE 1=1";
    
    if (!$includeDeleted) {
        $sql .= " AND a.is_deleted = 0";
    }
    
    $sql .= " ORDER BY a.report_date DESC, a.created_at DESC";
    
    $result = $conn->query($sql);
    $accomplishments = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $accomplishments[] = $row;
        }
    }
    
    $conn->close();
    return $accomplishments;
}

function getAccomplishmentById($id, $includeDeleted = false) {
    $conn = getDBConnection();
    
    $sql = "SELECT a.*, p.name as project_name
            FROM accomplishments a 
            LEFT JOIN projects p ON a.project_id = p.id
            WHERE a.id = ?";
    
    if (!$includeDeleted) {
        $sql .= " AND a.is_deleted = 0";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $accomplishment = $result->fetch_assoc();
    
    $conn->close();
    return $accomplishment;
}

function addAccomplishment($title, $description, $solution, $report_date, $project_id = null, $status = 'active') {
    $conn = getDBConnection();
    // Convert 0 or empty to NULL for database consistency
    $project_id = (!empty($project_id)) ? $project_id : null;
    
    $sql = "INSERT INTO accomplishments (title, description, solution, report_date, project_id, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssis", $title, $description, $solution, $report_date, $project_id, $status);
    $result = $stmt->execute();
    $insertId = $conn->insert_id;
    $conn->close();
    return $result ? $insertId : false;
}

function updateAccomplishment($id, $title, $description, $solution, $report_date, $project_id, $status) {
    $conn = getDBConnection();
    // Convert 0 or empty to NULL for database consistency
    $project_id = (!empty($project_id)) ? $project_id : null;
    
    $sql = "UPDATE accomplishments SET title = ?, description = ?, solution = ?, report_date = ?, project_id = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisi", $title, $description, $solution, $report_date, $project_id, $status, $id);
    $result = $stmt->execute();
    $conn->close();
    return $result;
}

function deleteAccomplishment($id) {
    $conn = getDBConnection();
    
    $sql = "UPDATE accomplishments 
            SET is_deleted = 1, deleted_at = CURRENT_TIMESTAMP 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function hardDeleteAccomplishment($id) {
    $conn = getDBConnection();
    
    $sql = "DELETE FROM accomplishments WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function restoreAccomplishment($id) {
    $conn = getDBConnection();
    
    $sql = "UPDATE accomplishments 
            SET is_deleted = 0, deleted_at = NULL 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $conn->close();
    
    return $result;
}

function getDeletedAccomplishments() {
    $conn = getDBConnection();
    
    $sql = "SELECT a.* 
            FROM accomplishments a 
            WHERE a.is_deleted = 1 
            ORDER BY a.deleted_at DESC";
    
    $result = $conn->query($sql);
    $accomplishments = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $accomplishments[] = $row;
        }
    }
    
    $conn->close();
    return $accomplishments;
}
