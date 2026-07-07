<?php
require 'core/config/database.php';
$conn = getDBConnection();

echo "--- Schema of media ---\n";
$res = $conn->query("DESCRIBE `media`");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . " | " . $row['Type'] . "\n";
    }
}

echo "\n--- Data in media ---\n";
$resData = $conn->query("SELECT * FROM `media` LIMIT 5");
if ($resData) {
    while ($row = $resData->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Path: " . $row['file_path'] . "\n";
    }
}

$conn->close();
?>
