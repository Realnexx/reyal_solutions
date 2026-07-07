<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('SELECT id, username, role_id FROM users LIMIT 10');
echo "USERS table:\n";
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$res = $conn->query('SELECT * FROM user_roles LIMIT 10');
echo "\nUSER_ROLES table:\n";
while($row = $res->fetch_assoc()) {
    print_r($row);
}
