<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count
$conn = getDBConnection();
$totalDataResult = $conn->query("
    SELECT COUNT(*) as count 
    FROM subscriptions s
    LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
    WHERE s.is_deleted = 0 AND sp.is_deleted = 0
");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "
    SELECT COUNT(*) as count 
    FROM subscriptions s
    LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
    WHERE s.is_deleted = 0 AND sp.is_deleted = 0
";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (s.customer_name LIKE ? OR sp.name LIKE ? OR s.start_date LIKE ? OR s.end_date LIKE ? OR s.status LIKE ?)";
    $params = array_fill(0, 5, "%$searchValue%");
    $types = "sssss";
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
$sql = "
    SELECT s.*, sp.name as plan_name, sp.price as plan_price
    FROM subscriptions s
    LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
    WHERE s.is_deleted = 0 AND sp.is_deleted = 0
";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (s.customer_name LIKE ? OR sp.name LIKE ? OR s.start_date LIKE ? OR s.end_date LIKE ? OR s.status LIKE ?)";
    $params = array_fill(0, 5, "%$searchValue%");
    $types = "sssss";
}

// Add ordering
$columns = ['s.customer_name', 'sp.name', 's.start_date', 's.end_date', 's.status'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY s.customer_name ASC";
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
    // Format status badge
    $statusClass = '';
    switch ($row['status']) {
        case 'active':
            $statusClass = 'bg-light-success text-success';
            break;
        case 'pending':
            $statusClass = 'bg-light-warning text-warning';
            break;
        case 'cancelled':
        case 'expired':
            $statusClass = 'bg-light-danger text-danger';
            break;
        default:
            $statusClass = 'bg-light-secondary text-secondary';
    }
    $statusBadge = '<span class="badge ' . $statusClass . ' rounded-pill px-3 shadow-sm">' . ucfirst($row['status']) . '</span>';
    
    // Format plan name with price
    $planInfo = $row['plan_name'] . ' - $' . number_format($row['plan_price'], 2);
    
    // Format dates
    $startDate = '<div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar me-1 text-primary opacity-75"></i>' . ($row['start_date'] ? date('M j, Y', strtotime($row['start_date'])) : 'N/A') . '</div>';
    $endDate = '<div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar-x me-1 text-danger opacity-75"></i>' . ($row['end_date'] ? date('M j, Y', strtotime($row['end_date'])) : 'N/A') . '</div>';
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="subscriptionActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="subscriptionActions' . $row['id'] . '">
                      <li><a class="dropdown-item view-subscription" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                      <li><a class="dropdown-item edit-subscription" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                      <li><a class="dropdown-item text-danger delete-subscription" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['customer_name']),
        $planInfo,
        $startDate,
        $endDate,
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

// Ensure no other output before JSON
ob_clean();
flush();

echo json_encode($response);