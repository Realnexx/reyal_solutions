<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$tables = $conn->query("SHOW TABLES");
while($table = $tables->fetch_array()) {
    echo "Table: " . $table[0] . "\n";
    $columns = $conn->query("DESCRIBE " . $table[0]);
    while($column = $columns->fetch_assoc()) {
        echo "  " . $column['Field'] . " (" . $column['Type'] . ")\n";
    }
}
$conn->close();
