<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SHOW COLUMNS FROM users");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . PHP_EOL;
}
$conn->close();
?>
