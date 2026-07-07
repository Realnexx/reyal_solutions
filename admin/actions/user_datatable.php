<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../models/user_model.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Prepare parameters for DataTables
$params = [
    'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
    'start' => isset($_POST['start']) ? intval($_POST['start']) : 0,
    'length' => isset($_POST['length']) ? intval($_POST['length']) : 10,
    'search' => isset($_POST['search']['value']) ? $_POST['search']['value'] : '',
    'status' => isset($_POST['status']) ? $_POST['status'] : '',
    'role_id' => isset($_POST['role_id']) ? $_POST['role_id'] : 0,
    'department_id' => isset($_POST['department_id']) ? $_POST['department_id'] : 0,
    'order_column' => isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 1,
    'order_dir' => isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc'
];

$result = getUsersDataTable($params);
$users = $result['data'];

$data = [];
foreach ($users as $user) {
    // Determine status badge color
    $statusColor = 'bg-light-success text-success';
    $status = strtolower($user['status'] ?? 'active');
    if ($status === 'inactive' || $status === 'suspended') {
        $statusColor = 'bg-light-danger text-danger';
    } elseif ($status === 'pending') {
        $statusColor = 'bg-light-warning text-warning';
    }
    
    $fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    $roleName = ($user['role_name'] ?? '') ?: 'No Role';
    
    // Avatar logic (placeholder or real)
    $avatar = !empty($user['avatar_path']) ? $user['avatar_path'] : 'assets/images/profile/user-1.jpg';

    $data[] = [
        '<div class="form-check"><input class="form-check-input user-checkbox" type="checkbox" value="' . ($user['id'] ?? 0) . '"></div>',
        '<div class="d-flex align-items-center">
            <img src="' . $avatar . '" alt="user" class="rounded-circle me-2" width="32" height="32">
            <div>
              <h6 class="mb-0">' . $fullName . '</h6>
              <small class="text-muted">' . ($user['username'] ?? 'N/A') . '</small>
            </div>
          </div>',
        $user['email'] ?? 'N/A',
        '<span class="badge bg-light-primary text-primary role-badge">' . $roleName . '</span>',
        '<span class="badge ' . $statusColor . ' user-status-badge">' . ucfirst($user['status'] ?? 'active') . '</span>',
        '   <div class="dropdown">
                <button class="btn btn-sm action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Actions
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item view-user" href="#" data-id="' . ($user['id'] ?? 0) . '"><i class="ti ti-eye me-2"></i>View</a></li>
                  <li><a class="dropdown-item edit-user" href="#" data-id="' . ($user['id'] ?? 0) . '"><i class="ti ti-edit me-2"></i>Edit</a></li>
                  <li><a class="dropdown-item change-password" href="#" data-id="' . ($user['id'] ?? 0) . '"><i class="ti ti-key me-2"></i>Change Password</a></li>
                  <li><a class="dropdown-item delete-user" href="#" data-id="' . ($user['id'] ?? 0) . '"><i class="ti ti-trash me-2"></i>Delete</a></li>
                </ul>
              </div>'
    ];
}

$response = [
    "draw" => $result['draw'],
    "recordsTotal" => $result['recordsTotal'],
    "recordsFiltered" => $result['recordsFiltered'],
    "data" => $data
];

echo json_encode($response);
exit;
