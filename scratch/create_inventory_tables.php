<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// Create inventory_products table
$sql1 = "CREATE TABLE IF NOT EXISTS `inventory_products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `sku` VARCHAR(100) UNIQUE,
    `category_id` INT(11),
    `description` TEXT,
    `cost_price` DECIMAL(12,2) DEFAULT 0.00,
    `selling_price` DECIMAL(12,2) DEFAULT 0.00,
    `stock_quantity` INT DEFAULT 0,
    `min_stock_level` INT DEFAULT 5,
    `is_active` TINYINT(1) DEFAULT 1,
    `is_deleted` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// Create inventory_product_images table
$sql2 = "CREATE TABLE IF NOT EXISTS `inventory_product_images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `is_primary` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `inventory_products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql1) === TRUE) {
    echo "Table inventory_products created successfully\n";
} else {
    echo "Error creating table inventory_products: " . $conn->error . "\n";
}

if ($conn->query($sql2) === TRUE) {
    echo "Table inventory_product_images created successfully\n";
} else {
    echo "Error creating table inventory_product_images: " . $conn->error . "\n";
}

$conn->close();
