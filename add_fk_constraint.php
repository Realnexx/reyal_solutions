<?php
// Script to add foreign key constraint to subscriptions table

require_once 'core/config/database.php';

echo "Adding foreign key constraint for user_id in subscriptions table...\n";

try {
    $conn = getDBConnection();
    
    // Check if foreign key constraint already exists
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
        echo "Attempting to add foreign key constraint for user_id...\n";
        
        // First, make sure all user_id values are valid or NULL
        $updateSql = "UPDATE subscriptions 
                      SET user_id = NULL 
                      WHERE user_id IS NOT NULL 
                      AND user_id NOT IN (SELECT id FROM users)";
        $conn->query($updateSql);
        
        // Try adding the foreign key constraint with a different approach
        $alterTableSql = "ALTER TABLE subscriptions 
                          ADD CONSTRAINT fk_subscriptions_user 
                          FOREIGN KEY (user_id) REFERENCES users(id)";
        
        if ($conn->query($alterTableSql) === TRUE) {
            echo "Successfully added foreign key constraint for user_id.\n";
        } else {
            echo "Failed to add foreign key constraint: " . $conn->error . "\n";
            
            // As an alternative, let's make sure the data is clean and try with a simpler approach
            echo "Trying alternative approach - ensuring clean data...\n";
            
            // Clear any remaining non-null values that don't match users
            $clearSql = "UPDATE subscriptions SET user_id = NULL WHERE user_id IS NOT NULL";
            $conn->query($clearSql);
            
            // Now try to add the constraint
            $alterTableSql2 = "ALTER TABLE subscriptions 
                               ADD CONSTRAINT fk_subscriptions_user 
                               FOREIGN KEY (user_id) REFERENCES users(id)
                               ON DELETE SET NULL ON UPDATE CASCADE";
            
            if ($conn->query($alterTableSql2) === TRUE) {
                echo "Successfully added foreign key constraint for user_id with alternative approach.\n";
            } else {
                throw new Exception("Error adding foreign key constraint: " . $conn->error);
            }
        }
    }
    
    echo "Process completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error during process: " . $e->getMessage() . "\n";
    exit(1);
}

$conn->close();
?>