<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("DESCRIBE tasks");
$cols = [];
while($row = $res->fetch_assoc()) $cols[] = $row;
header('Content-Type: application/json');
echo json_encode($cols);
?>
