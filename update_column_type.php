<?php
require_once 'core/config/database.php';

$conn = getDBConnection();

echo "Updating user_id column type to BIGINT UNSIGNED...\n";

// First, set all user_id values to NULL to avoid any data conflicts
$updateSql = "UPDATE subscriptions SET user_id = NULL WHERE user_id IS NOT NULL";
if ($conn->query($updateSql)) {
    echo "Cleared user_id values to avoid conflicts.\n";
} else {
    echo "Error clearing user_id values: " . $conn->error . "\n";
}

// Now modify the column type
$alterSql = "ALTER TABLE subscriptions MODIFY COLUMN user_id BIGINT UNSIGNED";
if ($conn->query($alterSql)) {
    echo "Successfully updated user_id column type to BIGINT UNSIGNED.\n";
} else {
    echo "Error updating column type: " . $conn->error . "\n";
}

$conn->close();
?>