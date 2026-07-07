<?php
require_once 'models/role_model.php';

echo "--- Testing Filtered Permissions Sync ---" . PHP_EOL;
try {
    $permissions = getAllPermissions();
    echo "Modules in Permissions (" . count($permissions) . "): " . implode(', ', array_keys($permissions)) . PHP_EOL;
    
    // Pages in DB
    $conn = getDBConnection();
    $resPages = $conn->query("SELECT name FROM pages WHERE is_deleted = 0");
    $pages = [];
    while($row = $resPages->fetch_assoc()) {
        $pages[] = $row['name'];
    }
    echo "Pages in DB (" . count($pages) . "): " . implode(', ', $pages) . PHP_EOL;
    $conn->close();

} catch (Exception $e) {
    echo "Error Syncing Permissions: " . $e->getMessage() . PHP_EOL;
}
?>
