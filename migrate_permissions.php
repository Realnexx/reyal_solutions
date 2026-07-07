<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// 1. Drop existing role_permissions table
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("DROP TABLE IF EXISTS role_permissions");

// 2. Create new role_permissions table referencing pages directly
$sql = "CREATE TABLE role_permissions (
    role_id BIGINT UNSIGNED NOT NULL,
    page_id BIGINT UNSIGNED NOT NULL,
    can_view TINYINT(1) NOT NULL DEFAULT 0,
    can_create TINYINT(1) NOT NULL DEFAULT 0,
    can_edit TINYINT(1) NOT NULL DEFAULT 0,
    can_delete TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (role_id, page_id),
    CONSTRAINT fk_rp_role_new FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    CONSTRAINT fk_rp_page_new FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "SUCCESS: role_permissions table re-created with pages reference." . PHP_EOL;
} else {
    echo "ERROR: " . $conn->error . PHP_EOL;
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");
$conn->close();
?>
