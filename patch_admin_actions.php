<?php
$file = 'admin/actions/admin_actions.php';
$content = file_get_contents($file);

// Add fields to create_project data array
$createDataSearch = "/('action' === 'create_project' \{.*?\\$data = \[.*?'description' => sanitizeInput\(.*?\\], 'string'\),)/s";
$createDataReplace = "$1\n        'image'               => '',\r\n        'tags'                => sanitizeInput(\$_POST['tags'] ?? '', 'string'),";

// Add upload logic to create_project
$createUploadSearch = "/('action' === 'create_project' \{.*?\\$data = \[.*?\\);.*?\\r?\\n\s*\\r?\\n\s*if \(empty\(\\s*\\$data\['name'\]\)\)/s";
$createUploadReplace = "$1\r\n\r\n    if (isset(\$_FILES['image']) && \$_FILES['image']['error'] === 0) {\r\n        \$targetDir = \"../../assets/images/projects/\";\r\n        if (!is_dir(\$targetDir)) mkdir(\$targetDir, 0755, true);\r\n        \$fileName = time() . '_' . basename(\$_FILES['image']['name']);\r\n        \$targetFile = \$targetDir . \$fileName;\r\n        if (move_uploaded_file(\$_FILES['image']['tmp_name'], \$targetFile)) {\r\n            \$data['image'] = 'assets/images/projects/' . \$fileName;\r\n        }\r\n    }\r\n\r\n    if (empty(\$data['name']))";

// Add fields to update_project data array
$updateDataSearch = "/('action' === 'update_project' \{.*?\\$data = \[.*?'description' => sanitizeInput\(.*?\\], 'string'\),)/s";
$updateDataReplace = "$1\n        'image'               => sanitizeInput(\$_POST['existing_image'] ?? '', 'string'),\r\n        'tags'                => sanitizeInput(\$_POST['tags'] ?? '', 'string'),";

// Add upload logic to update_project
$updateUploadSearch = "/('action' === 'update_project' \{.*?\\$data = \[.*?\\);.*?\\r?\\n\s*\\r?\\n\s*if \(empty\(\\s*\\$data\['name'\]\)\)/s";
$updateUploadReplace = "$1\r\n\r\n    if (isset(\$_FILES['image']) && \$_FILES['image']['error'] === 0) {\r\n        \$targetDir = \"../../assets/images/projects/\";\r\n        if (!is_dir(\$targetDir)) mkdir(\$targetDir, 0755, true);\r\n        \$fileName = time() . '_' . basename(\$_FILES['image']['name']);\r\n        \$targetFile = \$targetDir . \$fileName;\r\n        if (move_uploaded_file(\$_FILES['image']['tmp_name'], \$targetFile)) {\r\n            \$data['image'] = 'assets/images/projects/' . \$fileName;\r\n        }\r\n    }\r\n\r\n    if (empty(\$data['name']))";

// Perform replacements
$newContent = $content;
$newContent = preg_replace($createDataSearch, $createDataReplace, $newContent);
$newContent = preg_replace($updateDataSearch, $updateDataReplace, $newContent);
$newContent = preg_replace($createUploadSearch, $createUploadReplace, $newContent);
$newContent = preg_replace($updateUploadSearch, $updateUploadReplace, $newContent);

if ($newContent !== $content) {
    file_put_contents($file, $newContent);
    echo "File updated successfully.\n";
} else {
    echo "No changes were made. Regex might have failed.\n";
}
?>
