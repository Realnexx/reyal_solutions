<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SELECT * FROM media");
if ($result) {
    echo "Total media rows: " . $result->num_rows . "\n";
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Name: {$row['original_name']}, Deleted: {$row['is_deleted']}\n";
    }
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
