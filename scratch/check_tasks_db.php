<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM tasks ORDER BY id DESC LIMIT 5");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
