<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("DESCRIBE `clients`");
if ($res) {
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . " | " . $row['Type'] . " | Null: " . $row['Null'] . " | Key: " . $row['Key'] . "\n";
    }
} else {
    echo "Error: clients table check failed: " . $conn->error . "\n";
}
$conn->close();
