<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

function describeTable($conn, $table) {
    echo "--- Table: $table ---" . PHP_EOL;
    $res = $conn->query("DESCRIBE $table");
    if ($res) {
        while($row = $res->fetch_assoc()) {
            echo $row['Field'] . ' (' . $row['Type'] . ')' . PHP_EOL;
        }
    } else {
        echo "Error: " . $conn->error . PHP_EOL;
    }
    echo PHP_EOL;
}

describeTable($conn, 'role_permissions');
describeTable($conn, 'pages');
describeTable($conn, 'roles');

$conn->close();
?>
