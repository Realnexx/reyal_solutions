<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("DESCRIBE `team_members`");
if ($res) {
    echo "--- team_members schema ---\n";
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . " | " . $row['Type'] . "\n";
    }
}

echo "\n--- team_members data ---\n";
$res2 = $conn->query("SELECT * FROM `team_members`");
if ($res2) {
    while($row = $res2->fetch_assoc()) {
        print_r($row);
    }
}
$conn->close();
