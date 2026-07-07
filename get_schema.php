<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SHOW CREATE TABLE services");
$row = $res->fetch_assoc();
file_put_contents('schema_output.txt', $row['Create Table']);
echo "Schema written to schema_output.txt\n";
$conn->close();
?>
