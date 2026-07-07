<?php
// Initialize default permissions in the database
require_once '../../core/config/database.php';

$conn = getDBConnection();

// Default modules and actions
$modules = [
    'users' => 'User Management',
    'roles' => 'Roles & Permissions',
    'members' => 'Member Records',
    'families' => 'Families',
    'bec' => 'BEC (Basic Ecclesial Communities)',
    'sacraments' => 'Sacraments',
    'baptism' => 'Baptism',
    'first-communion' => 'First Communion',
    'confirmation' => 'Confirmation',
    'marriage' => 'Marriage',
    'funeral' => 'Funeral',
    'anointing' => 'Anointing/Blessings',
    'donations' => 'Donations',
    'income' => 'Income',
    'expenses' => 'Expenses',
    'events' => 'Events',
    'mass-schedule' => 'Mass Schedule',
    'volunteers' => 'Volunteers',
    'ministries' => 'Ministries',
    'projects' => 'Projects (Abalay sa Kabos)',
    'catechism' => 'Catechism',
    'pastoral-visits' => 'Pastoral Visits',
    'home-blessings' => 'Home Blessings',
    'certificates' => 'Certificates',
    'receipts' => 'Receipts',
    'announcements' => 'Announcements',
    'prayer-requests' => 'Prayer Requests',
    'gallery' => 'Gallery',
    'assets' => 'Assets',
    'supplies' => 'Supplies',
    'reports' => 'Reports',
    'analytics' => 'Analytics',
    'logs' => 'System Logs',
    'settings' => 'System Settings'
];

$actions = ['create', 'read', 'update', 'delete', 'print', 'download'];

$stmt = $conn->prepare("INSERT INTO permissions (module, action, slug, description) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE description = VALUES(description)");

$count = 0;
foreach ($modules as $module => $moduleName) {
    foreach ($actions as $action) {
        $slug = $module . '.' . $action;
        $description = ucfirst($action) . ' permission for ' . $moduleName;
        
        $stmt->bind_param("ssss", $module, $action, $slug, $description);
        if ($stmt->execute()) {
            $count++;
        }
    }
}

$stmt->close();

echo "Initialized $count permissions successfully.\n";

