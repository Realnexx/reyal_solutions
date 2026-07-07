<?php
$conn = new mysqli('localhost', 'root', '', 'reyal');
$res = $conn->query("SELECT avatar_path FROM users WHERE avatar_path IS NOT NULL LIMIT 5");
while($row = $res->fetch_assoc()) {
    echo $row['avatar_path'] . "\n";
}
$conn->close();
