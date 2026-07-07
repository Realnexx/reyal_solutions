<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SELECT DISTINCT category FROM media");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "Category: '{$row['category']}'\n";
    }
}
$conn->close();
