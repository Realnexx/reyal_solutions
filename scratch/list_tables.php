<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SHOW TABLES");
while ($row = $res->fetch_array()) {
    echo $row[0] . "\n";
}
$conn->close();
