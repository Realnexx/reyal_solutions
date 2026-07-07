<?php
require_once __DIR__ . '/../core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("DESCRIBE tasks");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
