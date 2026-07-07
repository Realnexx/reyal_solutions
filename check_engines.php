<?php
require_once 'core/config/database.php';

$conn = getDBConnection();

echo "Users table engine: ";
$result = $conn->query('SHOW TABLE STATUS WHERE Name = "users"');
if ($row = $result->fetch_assoc()) {
    echo $row['Engine'] . "\n";
} else {
    echo "Not found\n";
}

echo "Subscriptions table engine: ";
$result2 = $conn->query('SHOW TABLE STATUS WHERE Name = "subscriptions"');
if ($row2 = $result2->fetch_assoc()) {
    echo $row2['Engine'] . "\n";
} else {
    echo "Not found\n";
}

echo "Checking users table structure:\n";
$result3 = $conn->query('DESCRIBE users');
while ($row3 = $result3->fetch_assoc()) {
    echo "- " . $row3['Field'] . " " . $row3['Type'] . " " . $row3['Null'] . " " . $row3['Key'] . "\n";
}

$conn->close();
?>