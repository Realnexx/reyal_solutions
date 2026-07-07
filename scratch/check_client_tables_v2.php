<?php
require 'core/config/database.php';
$conn = getDBConnection();

$tablesToCheck = ['clients', 'projects', 'tasks', 'invoices'];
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
