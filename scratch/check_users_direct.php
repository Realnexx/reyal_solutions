<?php
$conn = new mysqli('localhost', 'root', '', 'reyal');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$res = $conn->query("DESCRIBE users");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
