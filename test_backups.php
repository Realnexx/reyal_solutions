<?php
session_start();
$_SESSION['user_id'] = 1; // mock session

echo "Testing Backup Actions...\n";

// 1. Test Create Backup
$_POST['action'] = 'create_backup_now';
ob_start();
include 'admin/actions/admin_actions.php';
$createOut = ob_get_clean();
echo "Create Backup Response: " . $createOut . "\n";

$res = json_decode($createOut, true);
if ($res && $res['success']) {
    $filename = $res['filename'];
    echo "Waiting 2 seconds before delete...\n";
    sleep(2);
    
    // 2. Test Delete Backup
    $_POST['action'] = 'delete_backup';
    $_POST['filename'] = $filename;
    ob_start();
    include 'admin/actions/admin_actions.php';
    $delOut = ob_get_clean();
    echo "Delete Backup Response: " . $delOut . "\n";
} else {
    echo "Backup creation failed. Cannot test delete.\n";
}
echo "Done.\n";
