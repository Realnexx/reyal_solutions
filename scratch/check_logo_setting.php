<?php
require 'core/helpers/functions.php';
$logo = getSetting('site_logo', 'NOT_FOUND');
echo "Logo setting in DB: " . $logo . "\n";
?>
