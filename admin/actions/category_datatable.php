<?php
require_once '../components/auth_check_api.php';
require_once '../../models/category_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

$canEdit   = hasPermission('categories.edit');
$canDelete = hasPermission('categories.delete');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count (excluding deleted records)
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM categories WHERE is_deleted = 0");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}
$conn->close();

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM categories c WHERE c.is_deleted = 0";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (c.name LIKE ? OR c.description LIKE ?)";
    $params = array_fill(0, 2, "%$searchValue%");
    $types = "ss";
}

$conn = getDBConnection();
$stmt = $conn->prepare($sql);
if ($stmt === false) {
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
if ($result) {
    $totalFiltered = $result->fetch_assoc()['count'];
} else {
    $totalFiltered = 0;
}

// Get actual data with pagination and sorting
$sql = "SELECT c.* 
        FROM categories c 
        WHERE c.is_deleted = 0";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (c.name LIKE ? OR c.description LIKE ?)";
    $params = array_fill(0, 2, "%$searchValue%");
    $types = "ss";
}

// Add ordering
$columns = ['c.name', 'c.description', 'c.created_at', 'c.status', 'c.id'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY c.name ASC";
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
    // Format status badge
    $statusClass = $row['status'] === 'active' ? 'bg-light-success text-success' : 
                   ($row['status'] === 'pending' ? 'bg-light-warning text-warning' : 'bg-light-danger text-danger');
    $statusBadge = '<span class="badge ' . $statusClass . ' rounded-pill px-3 shadow-sm">' . ucfirst($row['status']) . '</span>';
    
    // Format date
    $createdDate = '<div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar me-1 text-danger opacity-75"></i>' . date('Y-m-d', strtotime($row['created_at'])) . '</div>';
    
    // Format actions dropdown — respect permissions
    $dropdownItems = '';
    if ($canEdit) {
        $dropdownItems .= '<li><a class="dropdown-item edit-category" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>';
    }
    if ($canDelete) {
        $dropdownItems .= '<li><a class="dropdown-item text-danger delete-category" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>';
    }

    if (empty($dropdownItems)) {
        $actions = '<span class="text-danger small">No Access</span>';
    } else {
        $actions = '<div class="dropdown">
                    <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="categoryActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="categoryActions' . $row['id'] . '">
                      ' . $dropdownItems . '
                    </ul>
                  </div>';
    }
    
    $data[] = [
        htmlspecialchars($row['name']),
        htmlspecialchars($row['description']),
        $createdDate,
        $statusBadge,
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

// Clean any previous output and send only JSON
ob_clean();

// Encode JSON and check for errors
$json_response = json_encode($response);
if (json_last_error() !== JSON_ERROR_NONE) {
    // If there's a JSON encoding error, return error response
    $error_response = [
        "draw" => intval($requestData['draw']),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "JSON encoding error: " . json_last_error_msg()
    ];
    echo json_encode($error_response);
} else {
    echo $json_response;
}
?>