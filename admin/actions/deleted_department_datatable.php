<?php
require_once '../components/auth_check_api.php';
require_once '../../models/department_model.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count of deleted departments
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM departments WHERE is_deleted = 1");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM departments d LEFT JOIN users u ON d.head_user_id = u.id WHERE d.is_deleted = 1";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (d.name LIKE ? OR d.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
    $params = array_fill(0, 4, "%$searchValue%");
    $types = "ssss";
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw" => intval($requestData['draw']),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
    $conn->close();
    exit;
}

if (!empty($params)) {
    $bindResult = $stmt->bind_param($types, ...$params);
    if ($bindResult === false) {
        header('Content-Type: application/json');
        echo json_encode([
            "draw" => intval($requestData['draw']),
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => []
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
}
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    $totalFiltered = $result->fetch_assoc()['count'];
} else {
    $totalFiltered = 0;
}

// Get actual data with pagination and sorting
$sql = "SELECT d.*, u.first_name, u.last_name, u.username, d.deleted_at
        FROM departments d 
        LEFT JOIN users u ON d.head_user_id = u.id 
        WHERE d.is_deleted = 1";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (d.name LIKE ? OR d.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
    $params = array_fill(0, 4, "%$searchValue%");
    $types = "ssss";
}

// Add ordering
$columns = ['d.name', 'd.description', 'u.first_name', 'd.employee_count', 'd.status', 'd.deleted_at', 'd.id'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY d.deleted_at DESC"; // Order by deleted date by default
}

// Add pagination
if (isset($requestData['start']) && $requestData['length'] != -1) {
    $sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw" => intval($requestData['draw']),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => 0,
        "data" => []
    ]);
    $conn->close();
    exit;
}

if (!empty($params)) {
    $bindResult = $stmt->bind_param($types, ...$params);
    if ($bindResult === false) {
        header('Content-Type: application/json');
        echo json_encode([
            "draw" => intval($requestData['draw']),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => 0,
            "data" => []
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
}
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw" => intval($requestData['draw']),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => 0,
        "data" => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    // Format department head name
    $headName = 'N/A';
    if (!empty($row['first_name']) && !empty($row['last_name'])) {
        $headName = $row['first_name'] . ' ' . $row['last_name'];
    } elseif (!empty($row['username'])) {
        $headName = $row['username'];
    }
    
    // Format status badge
    $statusClass = $row['status'] === 'active' ? 'bg-light-success text-success' : 
                   ($row['status'] === 'pending' ? 'bg-light-warning text-warning' : 'bg-light-danger text-danger');
    $statusBadge = '<span class="badge ' . $statusClass . ' status-badge">' . ucfirst($row['status']) . '</span>';
    
    // Format deleted date
    $deletedDate = $row['deleted_at'] ? date('M j, Y g:i A', strtotime($row['deleted_at'])) : 'N/A';
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="deletedDepartmentActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="deletedDepartmentActions' . $row['id'] . '">
                      <li><a class="dropdown-item text-success restore-department" href="#" data-id="' . $row['id'] . '"><i class="ti ti-refresh fs-6 me-2"></i>Restore</a></li>
                      <li><a class="dropdown-item text-danger hard-delete-department" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Hard Delete</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['name']),
        htmlspecialchars($row['description']),
        '<div class="d-flex align-items-center">
            <img src="assets/images/profile/user-1.jpg" alt="user" class="user-avatar me-2">
            <div>
              <h6 class="mb-0">' . htmlspecialchars($headName) . '</h6>
              <small class="text-muted">Department Head</small>
            </div>
         </div>',
        $row['employee_count'],
        $statusBadge,
        $deletedDate,
        $actions
    ];
}

$conn->close();

// Return JSON response for DataTables
$response = [
    "draw" => intval($requestData['draw']),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
];

// Ensure no other output before JSON
ob_clean();
flush();

echo json_encode($response);