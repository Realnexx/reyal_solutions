<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/../../core/auth/auth.php';
require_once __DIR__ . '/../../models/role_model.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Prepare data for DataTables
$roles = getAllRolesWithCounts();

$data = [];
foreach ($roles as $role) {
    // Determine color class based on role name/slug
    $colorClass = 'bg-light-primary text-primary'; // Default
    $slug = strtolower($role['slug'] ?? 'user');
    
    if ($slug === 'admin') {
        $colorClass = 'bg-light-primary text-primary';
    } elseif ($slug === 'manager') {
        $colorClass = 'bg-light-info text-info';
    } elseif (strpos($slug, 'editor') !== false) {
        $colorClass = 'bg-light-warning text-warning';
    } else {
        $colorClass = 'bg-light-secondary text-secondary';
    }

    $data[] = [
        '<div class="form-check"><input class="form-check-input role-checkbox" type="checkbox" value="' . ($role['id'] ?? 0) . '"></div>',
        '<span class="badge ' . $colorClass . ' role-badge">' . ($role['name'] ?? 'N/A') . '</span>',
        $role['description'] ?? '',
        ($role['permission_count'] ?? 0) . ' permissions',
        ($role['user_count'] ?? 0) . ' users',
        '   <div class="dropdown">
                <button class="btn btn-sm action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Actions
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item edit-role" href="#" data-id="' . ($role['id'] ?? 0) . '"><i class="ti ti-edit me-2"></i>Edit Role</a></li>
                  <li><a class="dropdown-item manage-permissions" href="#" data-id="' . ($role['id'] ?? 0) . '"><i class="ti ti-settings me-2"></i>Manage Permissions</a></li>
                  <li><a class="dropdown-item delete-role" href="#" data-id="' . ($role['id'] ?? 0) . '"><i class="ti ti-trash me-2"></i>Delete</a></li>
                </ul>
              </div>'
    ];
}

$response = [
    "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
    "recordsTotal" => count($roles),
    "recordsFiltered" => count($roles),
    "data" => $data
];

echo json_encode($response);
exit;
