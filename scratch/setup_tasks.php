<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SHOW TABLES LIKE 'tasks'");
if ($result->num_rows > 0) {
    echo "Tasks table exists.\n";
    $columns = $conn->query("DESCRIBE tasks");
    while ($row = $columns->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Tasks table does not exist. Creating it...\n";
    $sql = "CREATE TABLE tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        project_id INT,
        project_name VARCHAR(255),
        assignee_id INT,
        assignee_name VARCHAR(255),
        status VARCHAR(50) DEFAULT 'Working on it',
        priority VARCHAR(50) DEFAULT 'Medium',
        due_date DATE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_deleted TINYINT(1) DEFAULT 0
    )";

}
$conn->close();
?>