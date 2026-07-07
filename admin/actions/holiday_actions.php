<?php
require_once '../components/auth_check_api.php';
require_once '../../models/holiday_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

if (!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'No action specified']);
    exit;
}

$action = $_POST['action'];

if ($action === 'get_all') {
    $holidays = getAllHolidays();
    
    $html = '';
    if (empty($holidays)) {
        $html = '<tr><td colspan="3" class="text-center">No holidays defined yet</td></tr>';
    } else {
        foreach ($holidays as $h) {
            $dateStr = date('M j, Y', strtotime($h['holiday_date']));
            $html .= '<tr>
                        <td>' . $dateStr . '</td>
                        <td>' . htmlspecialchars($h['name']) . '</td>
                        <td><button class="btn btn-sm btn-danger delete-holiday" data-id="' . $h['id'] . '"><i class="ti ti-trash"></i></button></td>
                      </tr>';
        }
    }
    echo json_encode(['success' => true, 'html' => $html]);
} elseif ($action === 'add') {
    $date = sanitizeInput($_POST['holiday_date'] ?? '', 'string');
    $name = sanitizeInput($_POST['holiday_name'] ?? '', 'string');
    
    if (empty($date) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Date and Name are required.']);
        exit;
    }
    
    if (addHoliday($date, $name)) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'create', 'holidays', 0, "Added holiday: $name on $date");
        echo json_encode(['success' => true, 'message' => 'Holiday added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
} elseif ($action === 'delete') {
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    if (deleteHoliday($id)) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'delete', 'holidays', $id, "Deleted holiday ID $id");
        echo json_encode(['success' => true, 'message' => 'Holiday deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
?>
