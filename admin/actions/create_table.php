<?php
require '../../core/config/database.php';
$conn = getDBConnection();

$sql = "CREATE TABLE IF NOT EXISTS default_solutions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    solution_text TEXT NOT NULL,
    is_active TINYINT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table default_solutions created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}
?>
