<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../models/product_model.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM products p LEFT JOIN platforms pl ON p.platform_id = pl.id LEFT JOIN categories c ON p.category = c.id WHERE p.is_deleted = 0");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM products p LEFT JOIN platforms pl ON p.platform_id = pl.id LEFT JOIN categories c ON p.category = c.id WHERE p.is_deleted = 0";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR pl.name LIKE ? OR c.name LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

// Add platform filter if provided
if (!empty($requestData['platform'])) {
    $platformValue = $requestData['platform'];
    $sql .= " AND pl.name = ?";
    $params[] = $platformValue;
    $types .= "s";
}

// Add order status filter if provided
if (!empty($requestData['order_status'])) {
    $orderStatusValue = $requestData['order_status'];
    $sql .= " AND p.order_status = ?";
    $params[] = $orderStatusValue;
    $types .= "s";
}

// Add product name filter if provided
if (!empty($requestData['product_name'])) {
    $productNameValue = $requestData['product_name'];
    if (is_array($productNameValue)) {
        $placeholders = implode(',', array_fill(0, count($productNameValue), '?'));
        $sql .= " AND p.name IN ($placeholders)";
        foreach ($productNameValue as $name) {
            $params[] = $name;
            $types .= "s";
        }
    } else {
        $sql .= " AND p.name = ?";
        $params[] = $productNameValue;
        $types .= "s";
    }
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
$sql = "SELECT p.id, p.name as product_name, pl.name as platform_name, c.name as category_name, p.price, p.total_orders, p.total_commission,
        CASE 
            WHEN p.total_commission > 1000 THEN 'High'
            WHEN p.total_commission > 500 THEN 'Good'
            WHEN p.total_commission > 100 THEN 'Average'
            ELSE 'Low'
        END as performance
        FROM products p
        LEFT JOIN platforms pl ON p.platform_id = pl.id
        LEFT JOIN categories c ON p.category = c.id
        WHERE p.is_deleted = 0";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR pl.name LIKE ? OR c.name LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

// Add platform filter if provided
if (!empty($requestData['platform'])) {
    $platformValue = $requestData['platform'];
    $sql .= " AND pl.name = ?";
    $params[] = $platformValue;
    $types .= "s";
}

// Add order status filter if provided
if (!empty($requestData['order_status'])) {
    $orderStatusValue = $requestData['order_status'];
    $sql .= " AND p.order_status = ?";
    $params[] = $orderStatusValue;
    $types .= "s";
}

// Add product name filter if provided
if (!empty($requestData['product_name'])) {
    $productNameValue = $requestData['product_name'];
    if (is_array($productNameValue)) {
        $placeholders = implode(',', array_fill(0, count($productNameValue), '?'));
        $sql .= " AND p.name IN ($placeholders)";
        foreach ($productNameValue as $name) {
            $params[] = $name;
            $types .= "s";
        }
    } else {
        $sql .= " AND p.name = ?";
        $params[] = $productNameValue;
        $types .= "s";
    }
}

// Add ordering
$columns = ['p.name', 'pl.name', 'c.name', 'p.price', 'p.total_orders', 'p.total_commission', 'performance', 'p.id'];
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
    // Format price and total commission
    $price = '&#8369;' . number_format($row['price'], 2);
    $totalCommission = '&#8369;' . number_format($row['total_commission'], 2);
    
    // Format performance badge
    $performanceClass = $row['performance'] === 'High' || $row['performance'] === 'Good' ? 'text-success' : 
                       ($row['performance'] === 'Average' ? 'text-info' : 'text-danger');
    $performanceBadge = '<span class="' . $performanceClass . '">' . $row['performance'] . '</span>';
    
    // Actions dropdown (matching platform design: outline-primary + icon)
    $actions = '<div class="dropdown">
                    <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="productActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="productActions' . $row['id'] . '">
                      <li><a class="dropdown-item view-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                      <li><a class="dropdown-item edit-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger delete-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                    </ul>
                  </div>';
    
    // Clean product name of multiple HTML encodings
    $productName = $row['product_name'];
    for ($i = 0; $i < 4; $i++) {
        $decoded = html_entity_decode($productName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($decoded === $productName) break;
        $productName = $decoded;
    }
    
    $data[] = [
        htmlspecialchars($productName, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($row['platform_name']),
        htmlspecialchars($row['category_name'] ?: 'N/A'),
        $price,
        $row['total_orders'],
        $totalCommission,
        $performanceBadge,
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
?>