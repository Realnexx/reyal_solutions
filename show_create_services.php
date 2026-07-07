<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SHOW CREATE TABLE services");
$row = $res->fetch_assoc();
echo $row['Create Table'];
$conn->close();
?>
