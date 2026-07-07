<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("DESCRIBE project_tasks");
while($row = $res->fetch_assoc()){
    print_r($row);
}
?>
