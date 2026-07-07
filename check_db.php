<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SHOW TABLES");
$tables = [];
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}
echo "TABLES:\n" . implode("\n", $tables);
$conn->close();
?>
