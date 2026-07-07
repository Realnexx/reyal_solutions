<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("SELECT * FROM `system_settings` WHERE `key` LIKE '%ceo%' OR `key` LIKE '%founder%' OR `key` LIKE '%quote%' OR `key` LIKE '%message%'");
if ($res && $res->num_rows > 0) {
    while($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "No matching settings found.\n";
}

echo "\n--- All settings keys ---\n";
$res2 = $conn->query("SELECT `key`, `value` FROM `system_settings`");
while($row = $res2->fetch_assoc()) {
    echo $row['key'] . " => " . $row['value'] . "\n";
}
$conn->close();
