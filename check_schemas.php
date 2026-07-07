<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$res1 = $conn->query("SHOW CREATE TABLE projects");
$row1 = $res1->fetch_assoc();
echo "PROJECTS:\n" . $row1['Create Table'] . "\n\n";

$res2 = $conn->query("SHOW CREATE TABLE tech_stack");
$row2 = $res2->fetch_assoc();
echo "TECH_STACK:\n" . $row2['Create Table'] . "\n\n";

$conn->close();
?>
