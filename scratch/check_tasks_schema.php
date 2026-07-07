<?php
include '../config/db_connect.php';
$res = $conn->query("DESCRIBE tasks");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
