<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$result = $conn->query("SHOW TABLES LIKE 'projects'");
if ($result->num_rows > 0) {
    echo "Table 'projects' exists.\n";
    $result = $conn->query("DESCRIBE projects");
    while($row = $result->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Table 'projects' does NOT exist.\n";
}
$conn->close();
?>
