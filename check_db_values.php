<?php
require_once 'models/setting_model.php';
$settings = getAllSystemSettings();
echo "site_logo: " . ($settings['site_logo'] ?? 'NOT SET') . "\n";
echo "site_favicon: " . ($settings['site_favicon'] ?? 'NOT SET') . "\n";
?>
