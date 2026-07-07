<?php
require_once 'core/config/database.php';
require_once 'models/success_stories_model.php';
$stories = getAllSuccessStories();
print_r($stories);
?>
