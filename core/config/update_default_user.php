<?php
// Script to update the default user with proper role relationship

require_once 'database.php';

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to database successfully.\n";

// First, let's get the admin role ID
$stmt = $conn->prepare("SELECT id FROM roles WHERE slug = 'admin'");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $role = $result->fetch_assoc();
    $adminRoleId = $role['id'];
    
    // Update the existing admin user to have the admin role
    $stmt = $conn->prepare("UPDATE users SET role_id = ? WHERE username = 'admin' OR email = 'admin@reyalsolutions.com'");
    $stmt->bind_param("i", $adminRoleId);
    
    if ($stmt->execute()) {
        echo "Admin user updated with role ID: $adminRoleId\n";
    } else {
        echo "Error updating admin user: " . $conn->error . "\n";
    }
} else {
    echo "Admin role not found in the database.\n";
    
    // Create the admin role first
    $stmt = $conn->prepare("INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)");
    $roleName = 'Administrator';
    $roleSlug = 'admin';
    $roleDescription = 'Administrator role';
    $stmt->bind_param("sss", $roleName, $roleSlug, $roleDescription);
    
    if ($stmt->execute()) {
        echo "Admin role created successfully.\n";
        $adminRoleId = $conn->insert_id;
        
        // Now update the admin user with the new role
        $stmt = $conn->prepare("UPDATE users SET role_id = ? WHERE username = 'admin' OR email = 'admin@reyalsolutions.com'");
        $stmt->bind_param("i", $adminRoleId);
        
        if ($stmt->execute()) {
            echo "Admin user updated with role ID: $adminRoleId\n";
        } else {
            echo "Error updating admin user: " . $conn->error . "\n";
        }
    } else {
        echo "Error creating admin role: " . $conn->error . "\n";
    }
}

// Check if other roles exist, create them if they don't
$roles = [
    ['name' => 'Manager', 'slug' => 'manager', 'description' => 'Manager role'],
    ['name' => 'Staff', 'slug' => 'staff', 'description' => 'Staff role']
];

foreach ($roles as $role) {
    $stmt = $conn->prepare("SELECT id FROM roles WHERE slug = ?");
    $stmt->bind_param("s", $role['slug']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $role['name'], $role['slug'], $role['description']);
        
        if ($stmt->execute()) {
            echo "Role '" . $role['name'] . "' created successfully.\n";
        } else {
            echo "Error creating role '" . $role['name'] . "': " . $conn->error . "\n";
        }
    }
}

$stmt->close();
$conn->close();

echo "\nDefault user update complete!\n";
?>