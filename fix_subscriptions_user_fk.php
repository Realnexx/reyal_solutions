<?php
// Script to fix user_id values and add foreign key constraint to subscriptions table

require_once 'core/config/database.php';

echo "Fixing user_id values in subscriptions table and adding foreign key constraint...\n";

try {
    $conn = getDBConnection();
    
    // First, let's check what user_id values exist that don't match users
    echo "Checking for invalid user_id values in subscriptions table...\n";
    $checkSql = "SELECT DISTINCT s.user_id 
                 FROM subscriptions s 
                 LEFT JOIN users u ON s.user_id = u.id 
                 WHERE u.id IS NULL AND s.user_id IS NOT NULL";
    $result = $conn->query($checkSql);
    
    if ($result && $result->num_rows > 0) {
        echo "Found " . $result->num_rows . " invalid user_id values. Setting them to NULL...\n";
        while ($row = $result->fetch_assoc()) {
            echo "  Invalid user_id: " . $row['user_id'] . "\n";
        }
        
        // Update invalid user_id values to NULL
        $updateSql = "UPDATE subscriptions s 
                      LEFT JOIN users u ON s.user_id = u.id 
                      SET s.user_id = NULL 
                      WHERE u.id IS NULL AND s.user_id IS NOT NULL";
        if ($conn->query($updateSql)) {
            echo "Successfully updated invalid user_id values to NULL.\n";
        } else {
            throw new Exception("Error updating user_id values: " . $conn->error);
        }
    } else {
        echo "No invalid user_id values found.\n";
    }
    
    // Now try to add the foreign key constraint
    echo "Adding foreign key constraint for user_id...\n";
    
    // First, check if there's already a constraint with this name
    $dropFkSql = "SELECT CONSTRAINT_NAME 
                  FROM information_schema.TABLE_CONSTRAINTS 
                  WHERE CONSTRAINT_SCHEMA = DATABASE() 
                  AND TABLE_NAME = 'subscriptions' 
                  AND CONSTRAINT_NAME = 'fk_subscriptions_user'";
    $fkCheck = $conn->query($dropFkSql);
    
    if ($fkCheck && $fkCheck->num_rows > 0) {
        echo "Dropping existing foreign key constraint with name 'fk_subscriptions_user'...\n";
        $conn->query("ALTER TABLE subscriptions DROP FOREIGN KEY fk_subscriptions_user");
    }
    
    // Add the foreign key constraint
    $addFkSql = "ALTER TABLE subscriptions 
                 ADD CONSTRAINT fk_subscriptions_user 
                 FOREIGN KEY (user_id) 
                 REFERENCES users(id) 
                 ON DELETE SET NULL 
                 ON UPDATE CASCADE";
    
    if ($conn->query($addFkSql) === TRUE) {
        echo "Successfully added foreign key constraint for user_id.\n";
    } else {
        throw new Exception("Error adding foreign key constraint: " . $conn->error);
    }
    
    echo "Fix completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error during fix: " . $e->getMessage() . "\n";
    exit(1);
}

$conn->close();
?>