<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM tech_stack");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Icon: [" . $row['icon'] . "]\n";
}
$conn->close();
?>
