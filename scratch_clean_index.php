<?php
$file = 'admin/index.php';
$content = file_get_contents($file);

// Strip all if
$content = preg_replace('/<\?php if \(hasPermission\([^)]+\)\):\s*(?:\/\/[^\n]+)?\?>/s', '', $content);
// Strip else
$content = preg_replace('/<\?php else: \?>.*?You do not have permission to view the Revenue chart.*?<\?php endif; \?>/s', '', $content);
// Strip all endif
$content = preg_replace('/<\?php endif; \?>/s', '', $content);

file_put_contents($file, $content);
echo "Stripped PHP tags\n";
