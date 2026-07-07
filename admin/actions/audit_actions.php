<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../models/audit_model.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'delete_selected':
        $ids = $_POST['ids'] ?? [];
        if (empty($ids) || !is_array($ids)) {
            echo json_encode(['success' => false, 'message' => 'No logs selected for deletion.']);
            break;
        }

        $count = deleteAuditLogs($ids);
        if ($count > 0) {
            // Also log the fact that they deleted audit logs!
            addAuditLog(
                $_SESSION['user_id'], 
                'delete', 
                'audit_logs', 
                0, 
                "Bulk deleted $count audit logs", 
                json_encode(['deleted_ids' => $ids])
            );
            
            echo json_encode(['success' => true, 'message' => "$count logs deleted successfully."]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete logs.']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
exit;
