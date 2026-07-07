<?php
require_once __DIR__ . '/../core/config/database.php';

$conn = getDBConnection();

echo "Seeding permissions...\n";

$permissions = [
    // Module: Users
    ['name' => 'View Users', 'slug' => 'user.view', 'category' => 'System', 'module' => 'Users', 'description' => 'Allow viewing user list and details'],
    ['name' => 'Create User', 'slug' => 'user.create', 'category' => 'System', 'module' => 'Users', 'description' => 'Allow creating new users'],
    ['name' => 'Edit User', 'slug' => 'user.edit', 'category' => 'System', 'module' => 'Users', 'description' => 'Allow editing existing users'],
    ['name' => 'Delete User', 'slug' => 'user.delete', 'category' => 'System', 'module' => 'Users', 'description' => 'Allow archiving users'],
    
    // Module: Roles
    ['name' => 'View Roles', 'slug' => 'role.view', 'category' => 'System', 'module' => 'Roles', 'description' => 'Allow viewing roles and permissions'],
    ['name' => 'Create Role', 'slug' => 'role.create', 'category' => 'System', 'module' => 'Roles', 'description' => 'Allow creating new roles'],
    ['name' => 'Edit Role', 'slug' => 'role.edit', 'category' => 'System', 'module' => 'Roles', 'description' => 'Allow editing existing roles'],
    ['name' => 'Delete Role', 'slug' => 'role.delete', 'category' => 'System', 'module' => 'Roles', 'description' => 'Allow deleting roles'],
    
    // Module: Permissions
    ['name' => 'Manage Permissions', 'slug' => 'permission.manage', 'category' => 'System', 'module' => 'Permissions', 'description' => 'Allow managing system-wide permissions'],
    
    // Module: Projects
    ['name' => 'View Projects', 'slug' => 'project.view', 'category' => 'Business', 'module' => 'Projects', 'description' => 'Allow viewing project list'],
    ['name' => 'Create Project', 'slug' => 'project.create', 'category' => 'Business', 'module' => 'Projects', 'description' => 'Allow creating projects'],
    ['name' => 'Edit Project', 'slug' => 'project.edit', 'category' => 'Business', 'module' => 'Projects', 'description' => 'Allow editing projects'],
    ['name' => 'Delete Project', 'slug' => 'project.delete', 'category' => 'Business', 'module' => 'Projects', 'description' => 'Allow deleting projects'],
];

$stmt = $conn->prepare("INSERT INTO permissions (name, slug, category, module, description, status, is_deleted) VALUES (?, ?, ?, ?, ?, 'active', 0)");

foreach ($permissions as $p) {
    $stmt->bind_param("sssss", $p['name'], $p['slug'], $p['category'], $p['module'], $p['description']);
    if ($stmt->execute()) {
        echo "Inserted: " . $p['name'] . "\n";
    } else {
        echo "Error inserting " . $p['name'] . ": " . $stmt->error . "\n";
    }
}

$stmt->close();
$conn->close();
echo "Seeding completed.\n";
