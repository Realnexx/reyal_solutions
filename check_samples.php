<?php
require_once 'core/config/database.php';

$conn = getDBConnection();
foreach (['clients', 'users', 'services'] as $table) {
    if ($table == 'users') {
        $res = $conn->query("SELECT id, first_name, last_name FROM $table LIMIT 5");
    } else {
        $res = $conn->query("SELECT id, name FROM $table LIMIT 5");
    }
    
    echo "--- $table samples ---\n";
    if ($res && $res->num_rows > 0) {
        while($row = $res->fetch_assoc()) {
            if ($table == 'users') {
                echo "ID: " . $row['id'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . "\n";
            } else {
                echo "ID: " . $row['id'] . ", Name: " . $row['name'] . "\n";
            }
        }
    } else {
        echo "No data found or error: " . ($conn->error ?: "Empty") . "\n";
    }
}
$conn->close();
?>
