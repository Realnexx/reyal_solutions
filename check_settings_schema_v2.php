<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("DESCRIBE system_settings");
echo "Column | Type\n";
while($row = $result->fetch_assoc()) {
    echo "{$row['Field']} | {$row['Type']}\n";
}
$conn->close();
?>
