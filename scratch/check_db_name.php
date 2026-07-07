<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT DATABASE()");
$row = $res->fetch_row();
echo "Current DB: " . $row[0];
?>
