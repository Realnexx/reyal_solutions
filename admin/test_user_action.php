<?php
// Direct test for user_actions.php - open this in a browser
$_POST['action'] = 'create_user';
$_POST['first_name'] = 'BrowserTestFirst';
$_POST['middle_name'] = '';
$_POST['last_name'] = 'BrowserTestLast';
$_POST['email'] = 'browsertest_' . time() . '@test.com';
$_POST['username'] = 'browsertest' . time();
$_POST['password'] = 'password123';
$_POST['status'] = 'active';
$_POST['role_id'] = 1;
$_POST['phone'] = '';

// Capture output
ob_start();
require_once __DIR__ . '/actions/user_actions.php';
$output = ob_get_clean();

header('Content-Type: text/plain');
echo "=== Raw Output from user_actions.php ===" . PHP_EOL;
echo $output . PHP_EOL;
echo "=== JSON Decode Test ===" . PHP_EOL;
$decoded = json_decode($output, true);
if ($decoded !== null) {
    echo "Valid JSON. Success: " . ($decoded['success'] ? 'TRUE' : 'FALSE') . PHP_EOL;
    if (!$decoded['success']) {
        echo "Message: " . $decoded['message'] . PHP_EOL;
    } else {
        echo "Created ID: " . $decoded['id'] . PHP_EOL;
        // Cleanup
        require_once __DIR__ . '/../core/config/database.php';
        $conn = getDBConnection();
        $conn->query("DELETE FROM users WHERE username LIKE 'browsertest%'");
        $conn->close();
        echo "Cleaned up test user." . PHP_EOL;
    }
} else {
    echo "INVALID JSON! JSON Error: " . json_last_error_msg() . PHP_EOL;
}
?>
