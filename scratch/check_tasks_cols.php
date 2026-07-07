<?php
$conn = new mysqli('localhost', 'root', '', 'reyal');
$res = $conn->query("DESCRIBE tasks");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
