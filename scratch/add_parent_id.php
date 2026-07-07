<?php
require_once __DIR__ . '/../core/config/database.php';
$conn = getDBConnection();
$conn->query("ALTER TABLE task_updates ADD COLUMN parent_id INT DEFAULT NULL AFTER task_id");
echo "Done";
?>
