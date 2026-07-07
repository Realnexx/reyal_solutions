<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SHOW TABLES");
echo "Tables:\n";
while($row = $result->fetch_array()) {
    echo $row[0] . "\n";
}
$conn->close();
?>
