<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("DESCRIBE system_settings");
while($row = $result->fetch_assoc()) {
    echo "{$row['Field']}\n";
}
$conn->close();
?>
