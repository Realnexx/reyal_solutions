<?php
require_once 'core/config/database.php';

foreach (['clients', 'services', 'users'] as $table) {
    $res = getDBConnection()->query("SHOW COLUMNS FROM $table LIKE 'name'");
    echo "$table has 'name' col: " . ($res->num_rows > 0 ? 'YES' : 'NO') . "\n";
}

echo "\nUsers name columns:\n";
$conn = getDBConnection();
$res = $conn->query("SHOW COLUMNS FROM users");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
?>
