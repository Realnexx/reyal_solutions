<?php
require 'core/config/database.php';
$conn = getDBConnection();

echo "--- Schema of system_settings ---\n";
$res = $conn->query("DESCRIBE `system_settings`");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Type'] . "\n";
}

echo "\n--- Data in system_settings ---\n";
$resData = $conn->query("SELECT * FROM `system_settings`");
while ($row = $resData->fetch_assoc()) {
    echo "Key: " . $row['key'] . " | Value: " . substr($row['value'], 0, 100) . "\n";
}

$conn->close();
?>
