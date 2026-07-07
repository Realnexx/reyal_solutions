<?php
$conn = new mysqli('localhost', 'root', '', 'reyal');
$res = $conn->query("SELECT first_name, last_name, status, deleted_at FROM users");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
