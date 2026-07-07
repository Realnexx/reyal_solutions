<?php
require_once 'core/config/database.php';

$conn = getDBConnection();

echo "Checking subscriptions table structure:\n";
$result = $conn->query('DESCRIBE subscriptions');
if ($result) {
    while($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " " . $row['Type'] . " " . $row['Null'] . " " . $row['Key'] . "\n";
    }
} else {
    echo "Error describing subscriptions table: " . $conn->error . "\n";
}

echo "\nChecking foreign keys for subscriptions:\n";
$foreignKeysResult = $conn->query("
    SELECT 
        CONSTRAINT_NAME,
        COLUMN_NAME,
        REFERENCED_TABLE_NAME,
        REFERENCED_COLUMN_NAME
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'subscriptions'
    AND REFERENCED_TABLE_NAME IS NOT NULL
");
if ($foreignKeysResult) {
    if ($foreignKeysResult->num_rows > 0) {
        while($row = $foreignKeysResult->fetch_assoc()) {
            echo "- " . $row['CONSTRAINT_NAME'] . " (" . $row['COLUMN_NAME'] . " -> " . $row['REFERENCED_TABLE_NAME'] . "." . $row['REFERENCED_COLUMN_NAME'] . ")\n";
        }
    } else {
        echo "No foreign keys found for subscriptions table\n";
    }
} else {
    echo "Error checking foreign keys: " . $conn->error . "\n";
}

$conn->close();
?>