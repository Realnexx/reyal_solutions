<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM permissions LIMIT 1");
print_r($res->fetch_assoc());
$conn->close();
