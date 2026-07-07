<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('SELECT id, name FROM roles');
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . "\n";
}
$conn->close();
