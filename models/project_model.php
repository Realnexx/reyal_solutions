<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all projects with joined client/manager names
 */
function getAllProjects() {
    $conn = getDBConnection();
    $sql = "SELECT p.*, 
                c.company_name AS client_name,
                CONCAT(u.first_name, ' ', u.last_name) AS manager_name,
                s.name AS service_name
            FROM projects p
            LEFT JOIN clients c ON p.client_id = c.id
            LEFT JOIN users u ON p.assigned_manager_id = u.id
            LEFT JOIN services s ON p.service_id = s.id
            WHERE p.deleted_at IS NULL
            ORDER BY p.created_at DESC";
    $result = $conn->query($sql);
    $projects = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row;
        }
    }
    $conn->close();
    return $projects;
}

/**
 * Get project by ID
 */
function getProjectById($id) {
    $conn = getDBConnection();
    $sql = "SELECT p.*, 
                c.company_name AS client_name,
                CONCAT(u.first_name, ' ', u.last_name) AS manager_name,
                s.name AS service_name
            FROM projects p
            LEFT JOIN clients c ON p.client_id = c.id
            LEFT JOIN users u ON p.assigned_manager_id = u.id
            LEFT JOIN services s ON p.service_id = s.id
            WHERE p.id = ? AND p.deleted_at IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $project;
}

/**
 * Create a project
 */
function createProject($data) {
    $conn = getDBConnection();
    $sql = "INSERT INTO projects (name, description, image, tags, client_id, service_id, assigned_manager_id, status, priority, start_date, end_date, budget, notes, progress_percentage)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return false;
    }
    // Correct types: 
    // s - name, s - description, i - client_id, i - service_id, i - assigned_manager_id, 
    // s - status, s - priority, s - start_date, s - end_date, d - budget, s - notes, d - progress_percentage
    $stmt->bind_param("ssssiiissssdsd",
        $data['name'],
        $data['description'],
        $data['image'],
        $data['tags'],
        $data['client_id'],
        $data['service_id'],
        $data['assigned_manager_id'],
        $data['status'],
        $data['priority'],
        $data['start_date'],
        $data['end_date'],
        $data['budget'],
        $data['notes'],
        $data['progress_percentage']
    );
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update a project
 */
function updateProject($id, $data) {
    $conn = getDBConnection();
    $sql = "UPDATE projects SET name=?, description=?, image=?, tags=?, client_id=?, service_id=?, assigned_manager_id=?, status=?, priority=?, start_date=?, end_date=?, budget=?, notes=?, progress_percentage=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return false;
    }
    // Correct types: 
    // s - name, s - description, i - client_id, i - service_id, i - assigned_manager_id, 
    // s - status, s - priority, s - start_date, s - end_date, d - budget, s - notes, d - progress_percentage, i - id
    $stmt->bind_param("ssssiiissssdsdi",
        $data['name'],
        $data['description'],
        $data['image'],
        $data['tags'],
        $data['client_id'],
        $data['service_id'],
        $data['assigned_manager_id'],
        $data['status'],
        $data['priority'],
        $data['start_date'],
        $data['end_date'],
        $data['budget'],
        $data['notes'],
        $data['progress_percentage'],
        $id
    );
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Soft delete a project
 */
function deleteProject($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE projects SET deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Search clients for datalist suggestions
 */
function searchClients($query = '', $limit = 10) {
    $conn = getDBConnection();
    if (!empty($query)) {
        $stmt = $conn->prepare("SELECT id, company_name AS name FROM clients WHERE company_name LIKE ? ORDER BY company_name ASC LIMIT ?");
        $searchTerm = "%$query%";
        $stmt->bind_param("si", $searchTerm, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT id, company_name AS name FROM clients ORDER BY company_name ASC LIMIT $limit");
    }
    
    $clients = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $clients[] = $row;
        }
    }
    
    if (isset($stmt)) $stmt->close();
    $conn->close();
    return $clients;
}

/**
 * Sync tech stacks for a project
 */
function setProjectTechStacks($projectId, $techIds) {
    $conn = getDBConnection();
    
    // 1. Delete existing associations
    $stmt = $conn->prepare("DELETE FROM project_tech_stack WHERE project_id = ?");
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    $stmt->close();
    
    // 2. Insert new associations
    if (!empty($techIds)) {
        $stmt = $conn->prepare("INSERT INTO project_tech_stack (project_id, tech_id) VALUES (?, ?)");
        foreach ($techIds as $techId) {
            $techId = (int)$techId;
            $stmt->bind_param("ii", $projectId, $techId);
            $stmt->execute();
        }
        $stmt->close();
    }
    
    $conn->close();
    return true;
}

/**
 * Get tech stack for a project
 */
function getProjectTechStacks($projectId, $fullDetails = false) {
    $conn = getDBConnection();
    if ($fullDetails) {
        $sql = "SELECT ts.* FROM tech_stack ts 
                JOIN project_tech_stack pts ON ts.id = pts.tech_id 
                WHERE pts.project_id = ?";
    } else {
        $sql = "SELECT tech_id FROM project_tech_stack WHERE project_id = ?";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        if ($fullDetails) {
            $data[] = $row;
        } else {
            $data[] = (int)$row['tech_id'];
        }
    }
    
    $stmt->close();
    $conn->close();
    return $data;
}

/**
 * Get all clients for initial datalist (optional fallback)
 */
function getAllClients() {
    return searchClients('', 10);
}

/**
 * Get all users with 'Manager' role for dropdown
 */
function getAllManagers() {
    $conn = getDBConnection();
    // Joining with roles table to filter by 'Manager' role
    $sql = "SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) AS full_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.status = 'active' AND u.deleted_at IS NULL AND r.name LIKE '%Manager%'
            ORDER BY u.first_name ASC";
    $result = $conn->query($sql);
    $managers = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $managers[] = $row;
        }
    }
    $conn->close();
    return $managers;
}
