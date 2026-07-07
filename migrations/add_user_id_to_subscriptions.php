<?php
// Migration script to add user_id column to subscriptions table

require_once __DIR__ . '/../core/config/database.php';

echo "Starting migration: Add user_id column to subscriptions table\n";

try {
    $conn = getDBConnection();
    
    // Check if the column already exists
    $checkColumnSql = "SHOW COLUMNS FROM subscriptions LIKE 'user_id'";
    $result = $conn->query($checkColumnSql);
    
    if ($result && $result->num_rows > 0) {
        echo "Column 'user_id' already exists in subscriptions table.\n";
    } else {
        echo "Adding 'user_id' column to subscriptions table...\n";
        
        // Add the user_id column
        $addColumnSql = "ALTER TABLE subscriptions ADD COLUMN user_id INT";
        if ($conn->query($addColumnSql) === TRUE) {
            echo "Successfully added 'user_id' column to subscriptions table.\n";
        } else {
            throw new Exception("Error adding 'user_id' column: " . $conn->error);
        }
    }
    
    // Check if the foreign key constraint already exists
    $checkFkSql = "SELECT CONSTRAINT_NAME 
                   FROM information_schema.KEY_COLUMN_USAGE 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'subscriptions' 
                   AND COLUMN_NAME = 'user_id'
                   AND REFERENCED_TABLE_NAME IS NOT NULL";
    $fkResult = $conn->query($checkFkSql);
    
    if ($fkResult && $fkResult->num_rows > 0) {
        echo "Foreign key constraint for 'user_id' already exists in subscriptions table.\n";
    } else {
        echo "Adding foreign key constraint for 'user_id' column...\n";
        
        // First, make sure there are no invalid user_id values in the table
        // Set user_id to NULL where it doesn't match an existing user
        $updateSql = "UPDATE subscriptions s 
                      LEFT JOIN users u ON s.user_id = u.id 
                      SET s.user_id = NULL 
                      WHERE s.user_id IS NOT NULL AND u.id IS NULL";
        $conn->query($updateSql);
        
        // Add the foreign key constraint
        $addFkSql = "ALTER TABLE subscriptions 
                     ADD CONSTRAINT fk_subscriptions_user 
                     FOREIGN KEY (user_id) 
                     REFERENCES users(id) 
                     ON DELETE SET NULL 
                     ON UPDATE CASCADE";
        if ($conn->query($addFkSql) === TRUE) {
            echo "Successfully added foreign key constraint for 'user_id'.\n";
        } else {
            throw new Exception("Error adding foreign key constraint: " . $conn->error);
        }
    }
    
    echo "Migration completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error during migration: " . $e->getMessage() . "\n";
    exit(1);
}

$conn->close();
?>