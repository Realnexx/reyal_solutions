<?php
require 'core/config/database.php';
$conn = getDBConnection();

// 1. Create table
$sql = "CREATE TABLE IF NOT EXISTS `features` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL UNIQUE,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if ($conn->query($sql)) {
    echo "Table 'features' created successfully or already exists.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

// 2. Populate table with default 12 features
$defaultFeatures = [
    "User Authentication & Roles",
    "Database Integration",
    "Payment Gateway",
    "API Integrations",
    "Admin Panel Dashboard",
    "Reporting & Analytics",
    "E-commerce & Shopping Cart",
    "Real-time Notifications & Chat",
    "File Storage & Document Management",
    "Multilingual Support",
    "Search & Filter System",
    "Security & Compliance"
];

$stmt = $conn->prepare("INSERT IGNORE INTO features (name, is_active) VALUES (?, 1)");
foreach ($defaultFeatures as $feat) {
    $stmt->bind_param("s", $feat);
    $stmt->execute();
}
$stmt->close();
echo "Default features seeded successfully.\n";

$conn->close();
