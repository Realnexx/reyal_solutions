<?php
$file = 'admin/index.php';
$content = file_get_contents($file);
$replacement = "require_once 'components/auth_check.php';\n\nif (!hasPermission('dashboard.view')) {\n    header('Location: restricted.php');\n    exit();\n}";
$content = str_replace("require_once 'components/auth_check.php';", $replacement, $content);
file_put_contents($file, $content);
echo "Updated index.php\n";
