<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("SELECT id, name, status FROM services");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
