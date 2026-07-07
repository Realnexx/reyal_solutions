<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'core/config/database.php';
$conn = getDBConnection();
if (!$conn) {
    die("Connection failed!");
}

echo "Connection established to " . DB_NAME . "\n";

$result = $conn->query("SHOW TABLES LIKE 'tasks'");
if ($result === false) {
    die("Query failed: " . $conn->error);
}

if ($result->num_rows > 0) {
    echo "Tasks table exists.\n";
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
    if ($conn->query($sql)) {
        echo "Tasks table created successfully.\n";
        // Insert dummy data
        $conn->query("INSERT INTO tasks (title, project_name, assignee_name, status, priority, due_date) VALUES 
            ('Design Homepage', 'E-commerce', 'John Doe', 'Working on it', 'High', '2025-05-10'),
            ('Fix Login Bug', 'E-commerce', 'Jane Smith', 'Done', 'Medium', '2025-05-05'),
            ('API Integration', 'Mobile App', 'Bob Johnson', 'Stuck', 'High', '2025-05-15'),
            ('SEO Audit', 'Website', 'Alice Williams', 'Working on it', 'Low', '2025-05-20')");
    } else {
        echo "Error creating table: " . $conn->error . "\n";
    }
}
$conn->close();
?>
