<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$sql = "CREATE TABLE IF NOT EXISTS task_updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NULL,
    user_name VARCHAR(255) NULL,
    content TEXT NOT NULL,
    scheduled_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if($conn->query($sql)){
    echo "Table task_updates created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}
?>
