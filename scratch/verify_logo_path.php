<?php
require 'core/helpers/functions.php';

$logo = getSystemSetting('site_logo', '');
echo "DB Logo Value: " . $logo . "\n";

$path = !empty($logo) ? '../' . $logo : '../admin/assets/images/logos/reyal.jpg';
echo "Resolved Logo Path (relative from public/): " . $path . "\n";

$fullPath = 'assets/images/logos/logo_1780022079.png';
echo "File exists on disk: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";
echo "Browser URL would be: http://localhost/reyal_solutions/" . $fullPath . "\n";
?>
