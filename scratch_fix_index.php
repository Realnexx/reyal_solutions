<?php
$file = 'admin/index.php';
$content = file_get_contents($file);

// Remove all injected lines
$content = preg_replace('/<\?php if \(hasPermission\([^\)]+\)\):(?: \/\/ [^\n]+)? \?>\n/', '', $content);
$content = preg_replace('/<\?php else: \?>\n/', '', $content);
$content = preg_replace('/<div class="alert alert-warning" role="alert">\n\s*<i class="ti ti-lock me-2"><\/i> You do not have permission to view the Revenue chart.\n\s*<\/div>\n/', '', $content);
$content = preg_replace('/<\?php endif; \?>\n/', '', $content);

file_put_contents($file, $content);
echo "Cleaned index.php\n";
