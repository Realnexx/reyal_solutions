<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT id, name, icon FROM services");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: [" . $row['name'] . "] | Icon: [" . $row['icon'] . "]\n";
}
$conn->close();
?>
