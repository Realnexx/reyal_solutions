<?php
// Mocking the $_POST
$_POST['action'] = 'get_user';
$_POST['id'] = 1; // Assuming user with id 1 exists or adjust accordingly

// Capture output
ob_start();
require_once 'admin/actions/user_actions.php';
$output = ob_get_clean();

echo "--- AJAX Output Mock ---" . PHP_EOL;
echo $output . PHP_EOL;
echo "--- End Output ---" . PHP_EOL;
?>
