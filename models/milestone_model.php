<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all milestones
 */
function getAllMilestones() {
    $conn = getDBConnection();
    $sql = "SELECT m.*, 
                   p.name AS project_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS owner_name,
                   u.avatar_path AS owner_image
            FROM milestones m
            LEFT JOIN projects p ON m.project_id = p.id
            LEFT JOIN users u ON m.owner_id = u.id
            WHERE m.deleted_at IS NULL
            ORDER BY m.due_date DESC, m.created_at DESC";
    $result = $conn->query($sql);
    $milestones = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $milestones[] = $row;
        }
    }
    $conn->close();
    return $milestones;
}

/**
 * Get milestone by ID
 */
function getMilestoneById($id) {
    $conn = getDBConnection();
    $sql = "SELECT m.*, 
                   p.name AS project_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS owner_name,
                   u.avatar_path AS owner_image
            FROM milestones m
            LEFT JOIN projects p ON m.project_id = p.id
            LEFT JOIN users u ON m.owner_id = u.id
            WHERE m.id = ? AND m.deleted_at IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $milestone = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $milestone;
}

/**
 * Create a milestone
 */
function createMilestone($data) {
    $conn = getDBConnection();
    $sql = "INSERT INTO milestones (name, project_id, owner_id, description, status, priority, due_date)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return false;
    }
    
    // Convert empty owner_id to NULL
    $owner_id = !empty($data['owner_id']) ? $data['owner_id'] : null;
    $due_date = !empty($data['due_date']) ? $data['due_date'] : null;

    $stmt->bind_param("siissss",
        $data['name'],
        $data['project_id'],
        $owner_id,
        $data['description'],
        $data['status'],
        $data['priority'],
        $due_date
    );
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update a milestone
 */
function updateMilestone($id, $data) {
    $conn = getDBConnection();
    $sql = "UPDATE milestones SET name=?, project_id=?, owner_id=?, description=?, status=?, priority=?, due_date=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return false;
    }

    $owner_id = !empty($data['owner_id']) ? $data['owner_id'] : null;
    $due_date = !empty($data['due_date']) ? $data['due_date'] : null;

    $stmt->bind_param("siissssi",
        $data['name'],
        $data['project_id'],
        $owner_id,
        $data['description'],
        $data['status'],
        $data['priority'],
        $due_date,
        $id
    );
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Soft delete a milestone
 */
function deleteMilestone($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE milestones SET deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Update milestone status (e.g., complete)
 */
function updateMilestoneStatus($id, $status) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE milestones SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
