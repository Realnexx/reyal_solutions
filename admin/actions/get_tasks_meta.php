<?php
require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';

$conn = getDBConnection();

// Fetch Projects
$projects = [];
$res = $conn->query("SELECT id, name FROM projects WHERE deleted_at IS NULL ORDER BY name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $projects[] = [
            'id' => $row['id'],
            'name' => $row['name']
        ];
    }
}

// Fetch Users (for Assignees)
$users = [];
$res = $conn->query("SELECT CONCAT(first_name, ' ', last_name) as full_name, avatar_path FROM users WHERE deleted_at IS NULL AND status = 'active' ORDER BY first_name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $users[] = [
            'full_name' => $row['full_name'],
            'profile_pic' => $row['avatar_path']
        ];
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'projects' => $projects,
    'users' => $users
]);
?>