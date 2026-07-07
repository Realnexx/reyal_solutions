<?php
require_once 'database.php';

// Drop the existing pages table if it exists
$dropSql = "DROP TABLE IF EXISTS pages";
if ($conn->query($dropSql) === TRUE) {
    echo "Existing pages table dropped successfully (if it existed).\n";
} else {
    echo "Error dropping pages table: " . $conn->error . "\n";
}

// Create the new pages table with the simplified structure
$sql = "CREATE TABLE pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    user_id BIGINT UNSIGNED,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    INDEX idx_is_deleted (is_deleted)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "Pages table created successfully with new structure.\n";
    
    // Insert sample data
    $samplePages = [
        [
            'name' => 'Home Page',
            'description' => 'Main landing page for the website',
            'user_id' => 1,
            'status' => 'active'
        ],
        [
            'name' => 'About Us',
            'description' => 'Company information page',
            'user_id' => 2,
            'status' => 'active'
        ],
        [
            'name' => 'Services',
            'description' => 'List of services provided',
            'user_id' => 3,
            'status' => 'active'
        ],
        [
            'name' => 'Contact',
            'description' => 'Contact information and form',
            'user_id' => 1,
            'status' => 'active'
        ],
        [
            'name' => 'Privacy Policy',
            'description' => 'Privacy policy information',
            'user_id' => 2,
            'status' => 'inactive'
        ],
        [
            'name' => 'Terms of Service',
            'description' => 'Terms and conditions',
            'user_id' => 3,
            'status' => 'active'
        ]
    ];
    
    $insertSql = "INSERT INTO pages (name, description, user_id, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    
    foreach ($samplePages as $page) {
        $stmt->bind_param('ssis', 
            $page['name'], 
            $page['description'], 
            $page['user_id'], 
            $page['status']
        );
        $stmt->execute();
    }
    
    echo "Sample pages inserted successfully.\n";
} else {
    echo "Error creating pages table: " . $conn->error . "\n";
}

$conn->close();
?>