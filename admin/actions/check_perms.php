<?php
require_once __DIR__ . '/../../core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM permissions WHERE slug LIKE '%service%'");
$perms = [];
while ($row = $res->fetch_assoc()) {
    $perms[] = $row;
}
echo json_encode($perms, JSON_PRETTY_PRINT);
$conn->close();
