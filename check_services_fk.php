<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// Check for foreign keys referencing 'services'
$sql = "SELECT TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE REFERENCED_TABLE_NAME = 'services' AND TABLE_SCHEMA = 'reyal'";

$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "Foreign Keys referencing 'services':\n";
    while($row = $result->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "No foreign keys referencing 'services'.\n";
}

// Also check 'services' own columns more specifically
$res = $conn->query("DESCRIBE services");
$columns = [];
while($row = $res->fetch_assoc()) {
    $columns[] = $row['Field'];
}
echo "Columns: " . implode(", ", $columns) . "\n";

$conn->close();
?>
