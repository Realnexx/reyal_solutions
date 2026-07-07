<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM tasks LIMIT 5");
$data = [];
while($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data, JSON_PRETTY_PRINT);
$conn->close();
