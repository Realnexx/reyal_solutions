<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

// Set the correct types to match projects.id and tech_stack.id
$sql = "CREATE TABLE IF NOT EXISTS `project_tech_stack` (
    `project_id` BIGINT(20) UNSIGNED NOT NULL,
    `tech_id` INT(11) NOT NULL,
    PRIMARY KEY (`project_id`, `tech_id`),
    CONSTRAINT `fk_pts_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pts_tech` FOREIGN KEY (`tech_id`) REFERENCES `tech_stack`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql)) {
    echo "Table `project_tech_stack` created successfully.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}
$conn->close();
?>
