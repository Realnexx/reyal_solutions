<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('SELECT * FROM permissions LIMIT 10');
while($row = $res->fetch_assoc()) {
    print_r($row);
}
