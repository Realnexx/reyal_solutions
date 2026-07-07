<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SHOW TABLES");
while($row = $res->fetch_row()){
    echo $row[0] . "\n";
}
echo "\n---\n";
$res = $conn->query("DESCRIBE tasks");
while($row = $res->fetch_assoc()){
    print_r($row);
}
?>
