<?php
require_once __DIR__ . '/../core/config/database.php';

$conn = getDBConnection();

// Inventory Batches Table
$sql = "CREATE TABLE IF NOT EXISTS inventory_batches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    batch_number VARCHAR(50),
    quantity_received INT NOT NULL,
    quantity_remaining INT NOT NULL,
    cost_price DECIMAL(10, 2),
    expiry_date DATE,
    supplier_info TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES inventory_products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql)) {
    echo "Table inventory_batches created successfully\n";
} else {
    echo "Error creating table inventory_batches: " . $conn->error . "\n";
}

// Inventory Stock Logs (History) Table
$sql = "CREATE TABLE IF NOT EXISTS inventory_stock_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    batch_id INT NULL,
    type ENUM('restock', 'sale', 'adjustment', 'damage', 'return', 'initial') NOT NULL,
    quantity_change INT NOT NULL, -- positive for add, negative for subtract
    new_quantity INT NOT NULL,
    reference_no VARCHAR(50),
    remarks TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES inventory_products(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES inventory_batches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql)) {
    echo "Table inventory_stock_logs created successfully\n";
} else {
    echo "Error creating table inventory_stock_logs: " . $conn->error . "\n";
}

$conn->close();
?>
