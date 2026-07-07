<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../models/creator_model.php';
require_once '../../core/helpers/functions.php';

// Set content type header for JSON responses
header('Content-Type: application/json');

// Get the action from POST data
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create_creator':

        $name = sanitizeInput($_POST['name'], 'string') ?? '';
        $username = sanitizeInput($_POST['username'], 'string') ?? '';
        $platform = sanitizeInput($_POST['platform'], 'string') ?? ''; // This is now the platform ID
        $payout_share = sanitizeInput($_POST['payout_share'], 'string') ?? '';
   
        $status = sanitizeInput($_POST['status'], 'string');

        if (empty($name) || empty($username) || empty($platform) || empty($payout_share)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        $result = createCreator($name, $username, $platform, $payout_share, $status);
        echo json_encode($result);
        break;

    case 'get_creator':
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Creator ID is required']);
            exit;
        }

        $creator = getCreatorById($id);
        if ($creator) {
            echo json_encode(['success' => true, 'creator' => $creator]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Creator not found']);
        }
        break;

    case 'update_creator':
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $username = $_POST['username'] ?? '';
        $platform = $_POST['platform'] ?? ''; // This is now the platform ID
        $payout_share = $_POST['payout_share'] ?? '';
        $status = $_POST['status'] ?? '';

        if (empty($id) || empty($name) || empty($username) || empty($platform) || empty($payout_share)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        $result = updateCreator($id, $name, $username, $platform, $payout_share, $status);
        echo json_encode($result);
        break;

    case 'delete_creator':
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Creator ID is required']);
            exit;
        }

        $result = deleteCreator($id);
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>