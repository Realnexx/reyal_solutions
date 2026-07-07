<?php
require_once 'models/role_model.php';

$conn = getDBConnection();

// Pages
$resPages = $conn->query("SELECT name FROM pages WHERE is_deleted = 0");
$pages = [];
while($row = $resPages->fetch_assoc()) {
    $pages[] = $row['name'];
}

// Permissions
$resPerms = $conn->query("SELECT DISTINCT module FROM permissions");
$perms = [];
while($row = $resPerms->fetch_assoc()) {
    $perms[] = $row['module'];
}

echo "--- DATABASE CHECK ---" . PHP_EOL;
echo "Pages in DB (" . count($pages) . "): " . implode(', ', $pages) . PHP_EOL;
echo "Modules in Permissions (" . count($perms) . "): " . implode(', ', $perms) . PHP_EOL;

$discrepancy = array_diff($perms, $pages);
if (!empty($discrepancy)) {
    echo "Discrepancy (Modules NOT in Pages): " . implode(', ', $discrepancy) . PHP_EOL;
} else {
    echo "No discrepancy found (Modules match Pages)." . PHP_EOL;
}

$conn->close();
?>
