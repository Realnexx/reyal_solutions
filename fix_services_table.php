<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

echo "Checking current table...\n";
$res = $conn->query("SHOW TABLES LIKE 'services'");
if ($res->num_rows > 0) {
    echo "Table found, dropping...\n";
    if ($conn->query("DROP TABLE `services`")) {
        echo "Dropped successfully.\n";
    } else {
        die("Drop failed: " . $conn->error);
    }
}

echo "Creating new table...\n";
$sql = "CREATE TABLE `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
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

if ($conn->query($sql)) {
    echo "Table 'services' created successfully.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

$conn->close();
?>
