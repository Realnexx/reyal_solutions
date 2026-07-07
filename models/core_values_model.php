<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Ensure core_values table exists
 */
function ensureCoreValuesTableExists() {
    $conn = getDBConnection();
    $sql = "CREATE TABLE IF NOT EXISTS `core_values` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(100) NOT NULL,
        `description` TEXT,
        `icon` VARCHAR(50) DEFAULT 'ti-bulb',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->query($sql);
    $conn->close();
}

// Auto-ensure table exists
ensureCoreValuesTableExists();

/**
 * Get all core values
 */
function getAllCoreValues() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM core_values ORDER BY created_at ASC";
    $result = $conn->query($sql);
    
    $values = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $values[] = $row;
        }
    }
    
    $conn->close();
    return $values;
}

/**
 * Create core value
 */
function createCoreValue($title, $description, $icon) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO core_values (title, description, icon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $icon);
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Delete core value
 */
function deleteCoreValue($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM core_values WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
