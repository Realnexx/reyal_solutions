<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("SELECT COUNT(*) as count FROM user_roles");
$row = $res->fetch_assoc();
echo "Total user_roles entries: " . $row['count'] . PHP_EOL;

$res2 = $conn->query("SELECT ur.user_id, u.username, COUNT(ur.role_id) as role_count 
                      FROM user_roles ur 
                      JOIN users u ON ur.user_id = u.id 
                      GROUP BY ur.user_id");
while($row2 = $res2->fetch_assoc()) {
    echo "User [{$row2['user_id']}] {$row2['username']}: {$row2['role_count']} roles" . PHP_EOL;
}

$conn->close();
?>
