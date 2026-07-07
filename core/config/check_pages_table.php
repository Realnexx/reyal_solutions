<?php
require_once 'database.php';

// Check if pages table exists
$tableExistsQuery = "SHOW TABLES LIKE 'pages'";
$result = $conn->query($tableExistsQuery);

if ($result->num_rows == 0) {
    // Table doesn't exist, create it using the SQL from the file
    $sql = "CREATE TABLE IF NOT EXISTS pages (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        url VARCHAR(255) NOT NULL UNIQUE,
        content LONGTEXT,
        template VARCHAR(100) DEFAULT 'basic',
        status ENUM('published', 'draft', 'archived', 'scheduled') DEFAULT 'draft',
        author VARCHAR(255),
        meta_title VARCHAR(255),
        meta_description TEXT,
        views INT UNSIGNED DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_url (url),
        INDEX idx_status (status),
        INDEX idx_author (author),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if ($conn->query($sql) === TRUE) {
        echo "Pages table created successfully.\n";
        
        // Insert sample data
        $samplePages = [
            [
                'title' => 'Home Page',
                'url' => '/index.html',
                'content' => 'Welcome to our homepage',
                'template' => 'basic',
                'status' => 'published',
                'author' => 'John Doe',
                'meta_title' => 'Home Page - Reyal Solutions',
                'meta_description' => 'Welcome to Reyal Solutions - Your trusted partner for digital solutions.'
            ],
            [
                'title' => 'About Us',
                'url' => '/about.html',
                'content' => 'About our company',
                'template' => 'basic',
                'status' => 'published',
                'author' => 'Jane Smith',
                'meta_title' => 'About Us - Reyal Solutions',
                'meta_description' => 'Learn more about Reyal Solutions and our mission.'
            ],
            [
                'title' => 'Services',
                'url' => '/services.html',
                'content' => 'Our services',
                'template' => 'landing',
                'status' => 'draft',
                'author' => 'Bob Johnson',
                'meta_title' => 'Our Services - Reyal Solutions',
                'meta_description' => 'Discover the services offered by Reyal Solutions.'
            ],
            [
                'title' => 'Contact',
                'url' => '/contact.html',
                'content' => 'Contact us page',
                'template' => 'contact',
                'status' => 'published',
                'author' => 'John Doe',
                'meta_title' => 'Contact Us - Reyal Solutions',
                'meta_description' => 'Get in touch with Reyal Solutions.'
            ]
        ];
        
        $insertSql = "INSERT IGNORE INTO pages (title, url, content, template, status, author, meta_title, meta_description) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        
        foreach ($samplePages as $page) {
            $stmt->bind_param('ssssssss', 
                $page['title'], 
                $page['url'], 
                $page['content'], 
                $page['template'], 
                $page['status'], 
                $page['author'], 
                $page['meta_title'], 
                $page['meta_description']
            );
            $stmt->execute();
        }
        
        echo "Sample pages inserted successfully.\n";
    } else {
        echo "Error creating pages table: " . $conn->error . "\n";
    }
} else {
    echo "Pages table already exists.\n";
}

$conn->close();
?>