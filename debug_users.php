<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

echo "--- Users & Roles Debug ---" . PHP_EOL;

// 1. Check users
$res = $conn->query("SELECT id, username, email FROM users LIMIT 10");
$users = [];
while($row = $res->fetch_assoc()) {
    $users[] = $row;
}

foreach ($users as $u) {
    echo "User [{$u['id']}]: {$u['username']} ({{$u['email']}})" . PHP_EOL;
    
    // Check assigned roles
    $resR = $conn->query("SELECT r.name FROM user_roles ur JOIN roles r ON ur.role_id = r.id WHERE ur.user_id = " . $u['id']);
    $roles = [];
    while($rowR = $resR->fetch_assoc()) {
        $roles[] = $rowR['name'];
    }
    echo "  Roles: " . (empty($roles) ? "NONE" : implode(', ', $roles)) . PHP_EOL;
}

$conn->close();
?>
