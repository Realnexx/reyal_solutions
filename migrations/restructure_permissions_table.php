<?php
require_once __DIR__ . '/../core/config/database.php';

$conn = getDBConnection();

echo "Starting migration: Restructure permissions table...\n";

// Disable foreign key checks to allow dropping tables
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Drop existing permissions table if it exists
$conn->query("DROP TABLE IF EXISTS permissions");

// 2. Create the new structured permissions table
$sql = "CREATE TABLE permissions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    module VARCHAR(80) NOT NULL,
    description TEXT,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_permissions_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "SUCCESS: permissions table created with the new structure.\n";
} else {
    echo "ERROR: " . $conn->error . "\n";
}

// 3. Update role_permissions to reference permissions table
// First, check if role_permissions exists
$res = $conn->query("SHOW TABLES LIKE 'role_permissions'");
if ($res->num_rows > 0) {
    // Recreate role_permissions to ensure FK is correct
    $conn->query("DROP TABLE role_permissions");
    $sql_rp = "CREATE TABLE role_permissions (
        role_id BIGINT UNSIGNED NOT NULL,
        permission_id BIGINT UNSIGNED NOT NULL,
        can_view TINYINT(1) NOT NULL DEFAULT 0,
        can_create TINYINT(1) NOT NULL DEFAULT 0,
        can_edit TINYINT(1) NOT NULL DEFAULT 0,
        can_delete TINYINT(1) NOT NULL DEFAULT 0,
        PRIMARY KEY (role_id, permission_id),
        CONSTRAINT fk_rp_role_new FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
        CONSTRAINT fk_rp_permission_new FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql_rp)) {
        echo "SUCCESS: role_permissions table re-created with reference to permissions.\n";
    } else {
        echo "ERROR: " . $conn->error . "\n";
    }
}

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$conn->close();
echo "Migration completed.\n";
