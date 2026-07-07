<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("DESCRIBE services");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
?>
