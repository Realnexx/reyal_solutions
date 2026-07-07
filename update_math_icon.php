<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$conn->query("UPDATE services SET icon = 'ti-calculator' WHERE id = 11");
echo "Updated rows: " . $conn->affected_rows;
$conn->close();
?>
