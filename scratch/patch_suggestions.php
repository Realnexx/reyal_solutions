<?php
$file = 'C:/xampp/htdocs/reyal_solutions/admin/actions/products_actions.php';
$content = file_get_contents($file);

// Find and replace the old get_tiktok_suggestions block
$pattern = '/\} else if \(\$action === \'get_tiktok_suggestions\'\) \{.*?\}/s';

$replacement = '} else if ($action === \'get_tiktok_suggestions\') {

    $keyword     = sanitizeInput($_POST[\'keyword\'] ?? \'\', \'string\');
    $projectRoot = dirname(__DIR__, 2);
    $scriptPath  = $projectRoot . DIRECTORY_SEPARATOR . \'scripts\' . DIRECTORY_SEPARATOR . \'tiktok_get_suggestions.js\';

    if (file_exists($scriptPath)) {
        $escapedScript  = escapeshellarg($scriptPath);
        $escapedKeyword = escapeshellarg($keyword);
        $escapedCwd     = escapeshellarg($projectRoot);

        if (PHP_OS_FAMILY === \'Windows\') {
            $command = "cmd /c cd /d {$escapedCwd} && node {$escapedScript} {$escapedKeyword} 2>nul";
        } else {
            $command = "cd {$escapedCwd} && node {$escapedScript} {$escapedKeyword} 2>/dev/null";
        }

        $output  = shell_exec($command);
        $decoded = $output ? json_decode($output, true) : null;

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            echo $output;
        } else {
            echo json_encode([]);
        }
    } else {
        echo json_encode([]);
    }

}';

$new_content = preg_replace($pattern, $replacement, $content, 1, $count);

if ($count === 1) {
    file_put_contents($file, $new_content);
    echo "Patched successfully.\n";
} else {
    echo "Pattern not matched. No changes made.\n";
}
