<?php
// Create modules table if it doesn't exist
require_once '../../core/config/database.php';

$conn = getDBConnection();

// Create modules table
$sql = "CREATE TABLE IF NOT EXISTS modules (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(190) NOT NULL,
    slug VARCHAR(80) NOT NULL,
    description VARCHAR(255) NULL,
    icon VARCHAR(50) NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_modules_slug (slug),
    KEY idx_modules_active (is_active),
    KEY idx_modules_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "Modules table created successfully.\n";
    
    // Insert default modules if table is empty
    $result = $conn->query("SELECT COUNT(*) as count FROM modules");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $defaultModules = [
            ['User Management', 'users', 'Manage system users', 'ti-users', 1],
            ['Roles & Permissions', 'roles', 'Manage roles and permissions', 'ti-shield', 2],
            ['Member Records', 'members', 'Manage parish members', 'ti-user', 3],
            ['Families', 'families', 'Manage family records', 'ti-home', 4],
            ['BEC (Basic Ecclesial Communities)', 'bec', 'Manage BEC zones', 'ti-map-pin', 5],
            ['Sacraments', 'sacraments', 'Manage sacraments', 'ti-building-church', 6],
            ['Baptism', 'baptism', 'Manage baptism records', 'ti-droplet', 7],
            ['First Communion', 'first-communion', 'Manage first communion records', 'ti-bread', 8],
            ['Confirmation', 'confirmation', 'Manage confirmation records', 'ti-hand-finger', 9],
            ['Marriage', 'marriage', 'Manage marriage records', 'ti-heart', 10],
            ['Funeral', 'funeral', 'Manage funeral records', 'ti-cross', 11],
            ['Anointing/Blessings', 'anointing', 'Manage anointing and blessings', 'ti-blessing', 12],
            ['Donations', 'donations', 'Manage donations', 'ti-gift', 13],
            ['Income', 'income', 'Manage income records', 'ti-currency-dollar', 14],
            ['Expenses', 'expenses', 'Manage expenses', 'ti-receipt', 15],
            ['Events', 'events', 'Manage parish events', 'ti-calendar-event', 16],
            ['Mass Schedule', 'mass-schedule', 'Manage mass schedules', 'ti-calendar', 17],
            ['Volunteers', 'volunteers', 'Manage volunteers', 'ti-user-check', 18],
            ['Ministries', 'ministries', 'Manage ministries', 'ti-users-group', 19],
            ['Projects (Abalay sa Kabos)', 'projects', 'Manage charity projects', 'ti-heart-handshake', 20],
            ['Catechism', 'catechism', 'Manage catechism classes', 'ti-book', 21],
            ['Pastoral Visits', 'pastoral-visits', 'Manage pastoral visits', 'ti-home-2', 22],
            ['Home Blessings', 'home-blessings', 'Manage home blessings', 'ti-home-heart', 23],
            ['Certificates', 'certificates', 'Manage certificates', 'ti-certificate', 24],
            ['Receipts', 'receipts', 'Manage receipts', 'ti-receipt-2', 25],
            ['Announcements', 'announcements', 'Manage announcements', 'ti-speakerphone', 26],
            ['Prayer Requests', 'prayer-requests', 'Manage prayer requests', 'ti-pray', 27],
            ['Gallery', 'gallery', 'Manage gallery', 'ti-photo', 28],
            ['Assets', 'assets', 'Manage assets', 'ti-package', 29],
            ['Supplies', 'supplies', 'Manage supplies', 'ti-box', 30],
            ['Reports', 'reports', 'View and generate reports', 'ti-file-report', 31],
            ['Analytics', 'analytics', 'View analytics', 'ti-chart-bar', 32],
            ['System Logs', 'logs', 'View system logs', 'ti-file-text', 33],
            ['System Settings', 'settings', 'Manage system settings', 'ti-settings', 34]
        ];
        
        $stmt = $conn->prepare("INSERT INTO modules (name, slug, description, icon, display_order) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($defaultModules as $index => $module) {
            $stmt->bind_param("ssssi", $module[0], $module[1], $module[2], $module[3], $module[4]);
            $stmt->execute();
        }
        
        $stmt->close();
        echo "Default modules inserted successfully.\n";
    }
} else {
    echo "Error creating modules table: " . $conn->error . "\n";
}

$conn->close();

