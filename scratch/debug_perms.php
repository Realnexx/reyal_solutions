<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
echo "Pages columns:\n";
$res = $conn->query("DESCRIBE pages");
while($row = $res->fetch_assoc()) print_r($row);

echo "\nRoles columns:\n";
$res = $conn->query("DESCRIBE roles");
while($row = $res->fetch_assoc()) print_r($row);

echo "\nAdmin role check:\n";
$res = $conn->query("SELECT * FROM roles");
while($row = $res->fetch_assoc()) print_r($row);

$conn->close();
