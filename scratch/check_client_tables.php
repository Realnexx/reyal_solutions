<?php
require 'core/config/database.php';
$conn = getDBConnection();

$resTables = $conn->query("SHOW TABLES");
echo "All Tables:\n";
while($row = $resTables->fetch_row()) {
    echo "- " . $row[0] . "\n";
}

$tablesToCheck = ['requests', 'quotations', 'users'];
foreach($tablesToCheck as $table) {
    $res = $conn->query("DESCRIBE `$table`");
    if ($res) {
        echo "\nSchema of `$table`:\n";
        while($row = $res->fetch_assoc()) {
            echo "  " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    }
}
$conn->close();
