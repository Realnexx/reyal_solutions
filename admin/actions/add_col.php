<?php
require_once __DIR__ . '/../../core/config/database.php';
$conn = getDBConnection();

$r = $conn->query("SHOW COLUMNS FROM users LIKE 'department_id'");
if ($r->num_rows == 0) {
    echo "Adding department_id to users table\n";
    $conn->query("ALTER TABLE users ADD COLUMN department_id INT NULL AFTER role_id");
    echo "Done.\n";
} else {
    echo "department_id already exists in users table.\n";
}
