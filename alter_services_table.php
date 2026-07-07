<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// Add missing columns
$queries = [
    "ALTER TABLE services ADD COLUMN IF NOT EXISTS `image` VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE services ADD COLUMN IF NOT EXISTS `category` VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE services ADD COLUMN IF NOT EXISTS `duration` VARCHAR(100) DEFAULT NULL"
];

foreach ($queries as $sql) {
    if ($conn->query($sql)) {
        echo "Executed: $sql\n";
    } else {
        echo "Error: " . $conn->error . " (Query: $sql)\n";
    }
}

$conn->close();
?>
