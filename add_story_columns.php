<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$sql1 = "ALTER TABLE `success_stories` ADD COLUMN `author_name` VARCHAR(255) AFTER `category`";
$sql2 = "ALTER TABLE `success_stories` ADD COLUMN `author_position` VARCHAR(255) AFTER `author_name`";

if ($conn->query($sql1)) {
    echo "author_name added.\n";
} else {
    echo "Error adding author_name: " . $conn->error . "\n";
}

if ($conn->query($sql2)) {
    echo "author_position added.\n";
} else {
    echo "Error adding author_position: " . $conn->error . "\n";
}

$conn->close();
?>
