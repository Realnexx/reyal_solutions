<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';

// Start output buffering to prevent any accidental output
ob_start();

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM platforms WHERE is_deleted = 0");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM platforms WHERE is_deleted = 0";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (name LIKE ? OR status LIKE ? OR rules_notes LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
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
$sql = "SELECT * FROM platforms WHERE is_deleted = 0";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (name LIKE ? OR status LIKE ? OR rules_notes LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

// Add ordering
$columns = ['name', 'status', 'commission_rate', 'rules_notes', 'created_at', 'id'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY name ASC";
}

// Add pagination
if (isset($requestData['start']) && $requestData['length'] != -1) {
    $sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);
}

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
    $statusClass = $row['status'] === 'connected' ? 'bg-light-success text-success' : 'bg-light-warning text-warning';
    $statusBadge = '<span class="badge ' . $statusClass . ' status-badge">' . ucfirst($row['status']) . '</span>';
    
    // Format commission rate
    $commissionRate = number_format($row['commission_rate'], 2) . '%';
    
    // Format created date
    $createdDate = date('M j, Y', strtotime($row['created_at']));
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="platformActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-6"></i> Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="platformActions' . $row['id'] . '">
                      <li><a class="dropdown-item view-platform" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                      <li><a class="dropdown-item edit-platform" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger delete-platform" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'),
        $statusBadge,
        $commissionRate,
        htmlspecialchars($row['rules_notes'], ENT_QUOTES, 'UTF-8'),
        $createdDate,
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