<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM subscription_plans WHERE is_deleted = 1");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM subscription_plans WHERE is_deleted = 1";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (name LIKE ? OR description LIKE ? OR price LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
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
$sql = "SELECT sp.*, GROUP_CONCAT(pi.inclusion SEPARATOR '|') as inclusions 
        FROM subscription_plans sp 
        LEFT JOIN plan_inclusions pi ON sp.id = pi.plan_id AND pi.is_deleted = 0
        WHERE sp.is_deleted = 1";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (sp.name LIKE ? OR sp.description LIKE ? OR sp.price LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

$sql .= " GROUP BY sp.id";

// Add ordering
$columns = ['sp.name', 'sp.price', 'sp.description', 'inclusions', 'sp.deleted_at'];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY sp.deleted_at DESC";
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
    $inclusions = $row['inclusions'] ? explode('|', $row['inclusions']) : [];
    $inclusionsList = '<ul class="inclusions-list">';
    foreach($inclusions as $inclusion) {
        if (!empty($inclusion)) {
            $inclusionsList .= '<li>' . htmlspecialchars($inclusion) . '</li>';
        }
    }
    $inclusionsList .= '</ul>';
    
    // Format price
    $price = '$' . number_format($row['price'], 2);
    
    // Format deleted date
    $deletedDate = date('M j, Y', strtotime($row['deleted_at']));
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="deletedPlanActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="deletedPlanActions' . $row['id'] . '">
                      <li><a class="dropdown-item view-deleted-plan" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                      <li><a class="dropdown-item restore-plan" href="#" data-id="' . $row['id'] . '"><i class="ti ti-refresh fs-6 me-2"></i>Restore</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger delete-permanently" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete Permanently</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['name']),
        $price,
        htmlspecialchars($row['description']),
        $inclusionsList,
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