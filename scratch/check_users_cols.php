<?php
require_once __DIR__ . '/core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("DESCRIBE users");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
