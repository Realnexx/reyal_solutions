<?php
require_once '../components/auth_check_api.php';
require_once '../../models/pages_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// DataTables server-side processing
$requestData = $_REQUEST;

// Get total count (excluding deleted records)
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM pages WHERE is_deleted = 0");
if ($totalDataResult) {
    $totalData = $totalDataResult->fetch_assoc()['count'];
} else {
    $totalData = 0;
}
$conn->close();

// Get filtered count
$sql = "SELECT COUNT(*) as count FROM pages p LEFT JOIN users u ON p.user_id = u.id WHERE p.is_deleted = 0";
$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)";
    $params = array_fill(0, 5, "%$searchValue%");
    $types = "sssss";
}

$conn = getDBConnection();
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
$sql = "SELECT p.*, u.first_name, u.last_name, u.username 
        FROM pages p 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE p.is_deleted = 0";

$params = [];
$types = "";

// Add search filter if provided
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)";
    $params = array_fill(0, 5, "%$searchValue%");
    $types = "sssss";
}

// Add ordering
$columns = ['p.name', 'p.description', 'u.first_name', 'p.created_at', 'p.status', 'p.id'];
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
    // Format status badge
    $statusClass = $row['status'] === 'active' ? 'bg-light-success text-success' :
        ($row['status'] === 'pending' ? 'bg-light-warning text-warning' : 'bg-light-danger text-danger');
    $statusBadge = '<span class="badge ' . $statusClass . ' rounded-pill px-3 shadow-sm">' . ucfirst($row['status']) . '</span>';

    // Format page author name
    $authorName = 'N/A';
    if (!empty($row['first_name']) && !empty($row['last_name'])) {
        $authorName = $row['first_name'] . ' ' . $row['last_name'];
    } elseif (!empty($row['username'])) {
        $authorName = $row['username'];
    }

    $authorHtml = '<div class="d-flex align-items-center">
        <img src="assets/images/profile/user-1.jpg" alt="user" class="user-avatar me-2">
        <div>
          <h6 class="mb-0">' . htmlspecialchars($authorName) . '</h6>
          <small class="text-muted">Author</small>
        </div>
     </div>';

    // Format date
    $createdDate = '<div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar me-1 text-danger opacity-75"></i>' . date('Y-m-d', strtotime($row['created_at'])) . '</div>';

    // Format actions dropdown
    $actionItems = '';

    if (hasPermission('pages.edit')) {
        $actionItems .= '<li><a class="dropdown-item edit-page" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>';
    }
    if (hasPermission('pages.delete')) {
        $actionItems .= '<li><a class="dropdown-item text-danger delete-page" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>';
    }

    if (empty($actionItems)) {
        $actions = '<span class="text-danger small">Restricted</span>';
    } else {
        $actions = '<div class="dropdown">
                        <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="pageActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="ti ti-settings fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="pageActions' . $row['id'] . '">' .
            $actionItems .
            '</ul>
                      </div>';
    }

    $data[] = [
        htmlspecialchars($row['name']),
        htmlspecialchars($row['description']),
        $authorHtml,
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

// Ensure no other output before JSON
ob_clean();
flush();

echo json_encode($response);
?>