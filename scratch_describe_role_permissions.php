<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('DESCRIBE role_permissions');
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
