<?php 
require '../../core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM tasks LIMIT 1");
$row = $res->fetch_assoc();
print_r(array_keys($row));
?>
