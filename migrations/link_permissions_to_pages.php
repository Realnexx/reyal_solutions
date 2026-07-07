<?php
require_once __DIR__ . '/../core/config/database.php';

$conn = getDBConnection();

echo "Starting migration: Link permissions to pages...\n";

// Disable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Alter permissions table
// Drop module, add page_id
$conn->query("ALTER TABLE permissions DROP COLUMN IF EXISTS module");
$conn->query("ALTER TABLE permissions ADD COLUMN page_id BIGINT UNSIGNED NOT NULL AFTER slug");
$conn->query("ALTER TABLE permissions ADD CONSTRAINT fk_permissions_page FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE");

// 2. Map existing permissions to pages
// We'll try to find a page that matches the category or module we previously had
// Or just assign them to the first available page for now to satisfy NOT NULL, then user can edit.
$resPages = $conn->query("SELECT id, name FROM pages WHERE is_deleted = 0 ORDER BY id ASC LIMIT 1");
if ($resPages && $resPages->num_rows > 0) {
    $firstPage = $resPages->fetch_assoc();
    $firstPageId = $firstPage['id'];
    $conn->query("UPDATE permissions SET page_id = $firstPageId WHERE page_id = 0 OR page_id IS NULL");
    echo "SUCCESS: Initial permissions mapped to Page ID: $firstPageId (" . $firstPage['name'] . ").\n";
} else {
    echo "WARNING: No active pages found. You might need to create pages first.\n";
}

// 3. Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$conn->close();
echo "Migration completed.\n";
