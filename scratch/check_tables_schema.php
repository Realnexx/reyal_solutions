<?php
require 'core/config/database.php';
$conn = getDBConnection();

function showSchema($conn, $tableName) {
    echo "--- Schema of table: $tableName ---\n";
    $res = $conn->query("DESCRIBE `$tableName`");
    if ($res) {
        while($row = $res->fetch_assoc()) {
            echo $row['Field'] . " | " . $row['Type'] . " | Null: " . $row['Null'] . " | Key: " . $row['Key'] . " | Default: " . $row['Default'] . " | Extra: " . $row['Extra'] . "\n";
        }
    } else {
        echo "Error: Table $tableName not found or error: " . $conn->error . "\n";
    }
    echo "\n";
}

showSchema($conn, 'leads');
showSchema($conn, 'users');
$conn->close();
