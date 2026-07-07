<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all integrations
 */
function getAllIntegrations() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM integrations ORDER BY name ASC";
    $result = $conn->query($sql);
    
    $integrations = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $integrations[] = $row;
        }
    }
    
    $conn->close();
    return $integrations;
}

/**
 * Get a single integration by ID
 */
function getIntegrationById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM integrations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $integration = null;
    if ($result && $result->num_rows > 0) {
        $integration = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $integration;
}

/**
 * Create a new integration
 */
function createIntegration($data) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO integrations (`type`, `name`, `description`, `api_key`, `api_secret`, `status`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
    $status = $isActive ? 'connected' : 'disconnected';

    $stmt->bind_param("ssssssi", 
        $data['type'], 
        $data['name'], 
        $data['description'], 
        $data['api_key'], 
        $data['api_secret'], 
        $status, 
        $isActive
    );
    
    $success = $stmt->execute();
    $id = $success ? $stmt->insert_id : null;
    
    $stmt->close();
    $conn->close();
    return $id;
}

/**
 * Update an existing integration
 */
function updateIntegration($id, $data) {
    $conn = getDBConnection();
    
    // Construct dynamic update query based on provided data
    $fields = [];
    $params = [];
    $types = "";
    
    $allowedFields = ['type', 'name', 'description', 'api_key', 'api_secret', 'status', 'is_active'];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $fields[] = "`$key` = ?";
            $params[] = $value;
            // Determine type
            if ($key === 'is_active') {
                $types .= "i";
            } else {
                $types .= "s";
            }
        }
    }
    
    if (empty($fields)) {
        return false;
    }
    
    $sql = "UPDATE integrations SET " . implode(", ", $fields) . " WHERE id = ?";
    $params[] = $id;
    $types .= "i";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters dynamically
    $bindNames[] = $types;
    for ($i = 0; $i < count($params); $i++) {
        $bindName = 'bind' . $i;
        $$bindName = $params[$i];
        $bindNames[] = &$$bindName;
    }
    
    call_user_func_array([$stmt, 'bind_param'], $bindNames);
    
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $success;
}

/**
 * Delete an integration
 */
function deleteIntegration($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM integrations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * Toggle integration status
 */
function toggleIntegrationStatus($id, $isActive) {
    $conn = getDBConnection();
    $status = $isActive ? 'connected' : 'disconnected';
    $stmt = $conn->prepare("UPDATE integrations SET is_active = ?, status = ? WHERE id = ?");
    $stmt->bind_param("isi", $isActive, $status, $id);
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    return $success;
}
?>
