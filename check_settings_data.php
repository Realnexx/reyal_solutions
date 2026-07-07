<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SELECT `key`, `value` FROM system_settings");
while($row = $result->fetch_assoc()) {
    echo "{$row['key']}: {$row['value']}\n";
}
$conn->close();
?>
