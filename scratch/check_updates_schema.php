<?php
include '../core/database/db_conn.php';
$res = $conn->query("DESCRIBE task_updates");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
