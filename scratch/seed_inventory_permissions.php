<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// 1. Create the page record if it doesn't exist
$pageName = 'Inventory Management';
$pageCheck = $conn->query("SELECT id FROM pages WHERE name = '$pageName'");

if ($pageCheck->num_rows == 0) {
    $conn->query("INSERT INTO pages (name, description, status) VALUES ('$pageName', 'Manage physical inventory and retail sales', 'active')");
    $pageId = $conn->insert_id;
    echo "Created page: $pageName (ID: $pageId)\n";
} else {
    $pageId = $pageCheck->fetch_assoc()['id'];
    echo "Page already exists: $pageName (ID: $pageId)\n";
}

// 2. Define permissions
$perms = [
    ['name' => 'View Inventory', 'slug' => 'inventory.view', 'desc' => 'Allow viewing the inventory list and dashboard'],
    ['name' => 'Create Inventory', 'slug' => 'inventory.create', 'desc' => 'Allow adding new products to inventory'],
    ['name' => 'Edit Inventory', 'slug' => 'inventory.edit', 'desc' => 'Allow editing existing inventory products'],
    ['name' => 'Delete Inventory', 'slug' => 'inventory.delete', 'desc' => 'Allow deleting products from inventory']
];

$permissionIds = [];
foreach ($perms as $p) {
    $slug = $p['slug'];
    $check = $conn->query("SELECT id FROM permissions WHERE slug = '$slug'");
    if ($check->num_rows == 0) {
        $name = $p['name'];
        $desc = $p['desc'];
        $conn->query("INSERT INTO permissions (name, slug, page_id, category, description, status) VALUES ('$name', '$slug', $pageId, 'Retail', '$desc', 'active')");
        $permId = $conn->insert_id;
        echo "Created permission: $name (ID: $permId)\n";
        $permissionIds[] = $permId;
    } else {
        $permId = $check->fetch_assoc()['id'];
        echo "Permission already exists: {$p['name']} (ID: $permId)\n";
        $permissionIds[] = $permId;
    }
}

// 3. Assign to Administrator role
$roleRes = $conn->query("SELECT id FROM roles WHERE slug = 'administrator' LIMIT 1");
if ($roleRow = $roleRes->fetch_assoc()) {
    $adminRoleId = $roleRow['id'];
    foreach ($permissionIds as $pId) {
        $check = $conn->query("SELECT * FROM role_permissions WHERE role_id = $adminRoleId AND permission_id = $pId");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO role_permissions (role_id, permission_id) VALUES ($adminRoleId, $pId)");
            echo "Assigned permission ID $pId to Administrator role (ID: $adminRoleId)\n";
        }
    }
} else {
    echo "Administrator role not found.\n";
}

$conn->close();
