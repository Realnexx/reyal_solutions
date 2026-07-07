<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$sql = "SELECT id, name, icon FROM tech_stack LIMIT 10";
$result = $conn->query($sql);
$items = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}
print_r($items);
$conn->close();
?>
