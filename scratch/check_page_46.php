<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM pages WHERE id = 46");
print_r($res->fetch_assoc());
$conn->close();
