<?php
require_once 'models/role_model.php';
$conn = getDBConnection();

echo "--- Pages ---" . PHP_EOL;
$res = $conn->query("SELECT id, name FROM pages WHERE is_deleted = 0");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . PHP_EOL;
}
echo PHP_EOL;

echo "--- Existing Role Permissions ---" . PHP_EOL;
$res = $conn->query("SELECT * FROM role_permissions LIMIT 10");
while($row = $res->fetch_assoc()) {
    print_r($row);
}

$conn->close();
?>
