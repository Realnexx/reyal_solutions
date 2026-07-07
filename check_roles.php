<?php
require_once 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query('SELECT role_id, user_type, COUNT(*) as count FROM users GROUP BY role_id, user_type');
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
