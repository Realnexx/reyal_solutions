<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT * FROM task_updates");
while($row = $res->fetch_assoc()){
    print_r($row);
}
?>
