<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Ensure tech_stack table exists
 */
function ensureTechStackTableExists() {
    $conn = getDBConnection();
    $sql = "CREATE TABLE IF NOT EXISTS `tech_stack` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `category` VARCHAR(100) NOT NULL,
        `icon` VARCHAR(100) DEFAULT 'ti-cpu',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->query($sql);
    $conn->close();
}

// Auto-ensure table exists on include
ensureTechStackTableExists();

/**
 * Get all tech stack items
 */
function getAllTechStack() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM tech_stack ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $items = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    $conn->close();
    return $items;
}

/**
 * Get a single tech item by ID
 */
function getTechById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM tech_stack WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $item;
}

/**
 * Create a new tech item
 */
function createTech($name, $category, $icon) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO tech_stack (name, category, icon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $category, $icon);
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update a tech item
 */
function updateTech($id, $name, $category, $icon) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE tech_stack SET name = ?, category = ?, icon = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $category, $icon, $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Delete a tech item
 */
function deleteTech($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM tech_stack WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
