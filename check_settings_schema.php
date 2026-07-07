<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("DESCRIBE system_settings");
echo "Column | Type | Null | Key | Default | Extra\n";
while($row = $result->fetch_assoc()) {
    echo "{$row['Field']} | {$row['Type']} | {$row['Null']} | {$row['Key']} | {$row['Default']} | {$row['Extra']}\n";
}
$conn->close();
?>
