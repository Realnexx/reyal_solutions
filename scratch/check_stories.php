<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT id, title, excerpt, content, author_name, author_position FROM success_stories");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
