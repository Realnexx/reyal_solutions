<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Ensure services table exists
 */
function ensureServicesTableExists() {
    $conn = getDBConnection();
    $sql = "CREATE TABLE IF NOT EXISTS `services` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `icon` VARCHAR(100),
        `description` TEXT,
        `features` TEXT,
        `category` VARCHAR(100),
        `pricing_type` VARCHAR(100),
        `price` VARCHAR(100),
        `duration` VARCHAR(100),
        `status` ENUM('Active', 'Inactive', 'Pending') DEFAULT 'Active',
        `image` VARCHAR(255),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->query($sql);
    $conn->close();
}

// Auto-ensure table exists
ensureServicesTableExists();

/**
 * Get all services
 */
function getAllServices() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM services ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $services = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }
    }
    
    $conn->close();
    return $services;
}

/**
 * Get service by ID
 */
function getServiceById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $service;
}

/**
 * Create service
 */
function createService($data) {
    $conn = getDBConnection();
    
    // Map status and pricing_type to lowercase for existing DB enum
    $status = strtolower($data['status'] ?? 'active');
    $pricing_type = 'fixed';
    if (stripos($data['pricing_type'], 'hourly') !== false) $pricing_type = 'hourly';
    if (stripos($data['pricing_type'], 'package') !== false) $pricing_type = 'package';
    
    // Sanitize price to decimal
    $price = preg_replace('/[^0-9.]/', '', $data['price']);
    if (empty($price)) $price = 0;
    
    // Convert features to JSON array for existing DB CHECK constraint
    $features_raw = $data['features'] ?? '';
    $features_array = array_filter(array_map('trim', explode("\n", $features_raw)));
    $features_json = json_encode($features_array);
    
    $stmt = $conn->prepare("INSERT INTO services (name, icon, description, features, category, pricing_type, price, duration, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", 
        $data['name'], 
        $data['icon'],
        $data['description'], 
        $features_json, 
        $data['category'], 
        $pricing_type, 
        $price, 
        $data['duration'], 
        $status, 
        $data['image']
    );
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update service
 */
function updateService($id, $data) {
    $conn = getDBConnection();
    
    // Map status and pricing_type
    $status = strtolower($data['status'] ?? 'active');
    $pricing_type = 'fixed';
    if (stripos($data['pricing_type'], 'hourly') !== false) $pricing_type = 'hourly';
    if (stripos($data['pricing_type'], 'package') !== false) $pricing_type = 'package';
    
    $price = preg_replace('/[^0-9.]/', '', $data['price']);
    if (empty($price)) $price = 0;
    
    $features_raw = $data['features'] ?? '';
    $features_array = array_filter(array_map('trim', explode("\n", $features_raw)));
    $features_json = json_encode($features_array);
    
    $sql = "UPDATE services SET name = ?, icon = ?, description = ?, features = ?, category = ?, pricing_type = ?, price = ?, duration = ?, status = ?";
    $params = [$data['name'], $data['icon'], $data['description'], $features_json, $data['category'], $pricing_type, $price, $data['duration'], $status];
    $types = "sssssssss";
    
    if (isset($data['image']) && !empty($data['image'])) {
        $sql .= ", image = ?";
        $params[] = $data['image'];
        $types .= "s";
    }
    
    $sql .= " WHERE id = ?";
    $params[] = $id;
    $types .= "i";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Delete service
 */
function deleteService($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
