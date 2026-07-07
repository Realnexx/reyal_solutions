<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('DESCRIBE permissions');
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
