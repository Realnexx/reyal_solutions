<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count of deleted products
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM products p LEFT JOIN platforms pl ON p.platform_id = pl.id WHERE p.is_deleted = 1");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM products p LEFT JOIN platforms pl ON p.platform_id = pl.id WHERE p.is_deleted = 1";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR p.category LIKE ? OR pl.name LIKE ? OR p.price LIKE ?)";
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
$sql = "SELECT p.*, pl.name as platform_name 
        FROM products p 
        LEFT JOIN platforms pl ON p.platform_id = pl.id 
        WHERE p.is_deleted = 1";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR p.category LIKE ? OR pl.name LIKE ? OR p.price LIKE ?)";
    $params = array_fill(0, 4, "%$searchValue%");
    $types = "ssss";
}

// Add ordering
$columns = ['p.name', 'pl.name', 'p.price', 'p.total_orders', 'p.total_commission', 'p.id'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY p.name ASC";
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
    // Format price
    $price = '$' . number_format($row['price'], 2);
    
    // Format platform badge
    $platformBadge = '<span class="badge bg-primary">' . htmlspecialchars($row['platform_name']) . '</span>';
    
    // Format total commission
    $totalCommission = '$' . number_format($row['total_commission'], 2);
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="deletedProductActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-6"></i> Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="deletedProductActions' . $row['id'] . '">
                      <li><a class="dropdown-item restore-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-refresh fs-6 me-2"></i>Restore</a></li>
                      <li><a class="dropdown-item text-danger hard-delete-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Hard Delete</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['name']),
        $platformBadge,
        $price,
        $row['total_orders'],
        $totalCommission,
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