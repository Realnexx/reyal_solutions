<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('DESCRIBE users');
while($r = $res->fetch_assoc()) {
    echo $r['Field'] . ' | ' . $r['Type'] . "\n";
}
$conn->close();
