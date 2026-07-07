<?php
// Set content type header first to prevent any other output
header('Content-Type: application/json');

require_once '../../../core/auth/auth.php';
require_once '../../../core/config/database.php';
require_once '../../../models/creator_model.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM creators WHERE is_deleted = 0");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM creators c LEFT JOIN platforms p ON c.platform_id = p.id WHERE c.is_deleted = 0";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (c.name LIKE ? OR c.username LIKE ? OR p.name LIKE ?)";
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
$sql = "SELECT c.*, p.name as platform_name,
               COALESCE(ac.assigned_links, 0) as assigned_links,
               COALESCE(te.total_earnings, 0) as total_earnings
        FROM creators c 
        LEFT JOIN platforms p ON c.platform_id = p.id
        WHERE c.is_deleted = 0";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (c.name LIKE ? OR c.username LIKE ? OR p.name LIKE ?)";
    $params = array_fill(0, 3, "%$searchValue%");
    $types = "sss";
}

// Add ordering
$columns = ['c.name', 'c.username', 'p.name', 'ac.assigned_links', 'te.total_earnings', 'c.id'];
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
    // Format platform badge
    $platform = $row['platform_name'] ?? 'N/A';
    $platformClass = strtolower($platform) === 'shopee' ? 'bg-primary' : 'bg-warning text-dark';
    $platformBadge = '<span class="badge ' . $platformClass . '">' . ucfirst(htmlspecialchars($platform)) . '</span>';
    
    // Format status badge
    $statusClass = $row['status'] === 'active' ? 'bg-light-success text-success' : 'bg-light-warning text-warning';
    $statusBadge = '<span class="badge ' . $statusClass . '">' . ucfirst(htmlspecialchars($row['status'])) . '</span>';
    
    // Format actions dropdown
    $actions = '<div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="creatorActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="creatorActions' . $row['id'] . '">
                      <li><a class="dropdown-item view-creator" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                      <li><a class="dropdown-item edit-creator" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                      <li><a class="dropdown-item text-danger delete-creator" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                    </ul>
                  </div>';
    
    $data[] = [
        htmlspecialchars($row['name']),
        htmlspecialchars($row['username']),
        $platformBadge,
        $row['assigned_links'],
        '$' . number_format($row['total_earnings'], 2),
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