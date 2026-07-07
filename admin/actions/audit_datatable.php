<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

$conn = getDBConnection();

// Datatable parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$row = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage = isset($_POST['length']) ? intval($_POST['length']) : 25;
$columnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0; // Column index
$columnName = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'created_at'; // Column name
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc'; // asc or desc
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : ''; // Search value

// Custom filters
$filterAction = isset($_POST['action_filter']) ? $_POST['action_filter'] : '';
$filterEntity = isset($_POST['entity_filter']) ? $_POST['entity_filter'] : '';
$filterUser = isset($_POST['user_filter']) ? $_POST['user_filter'] : '';
$filterDate = isset($_POST['date_filter']) ? $_POST['date_filter'] : '';

// Map datatable column indexes to database column names
$columnsMap = [
    1 => 'created_at',
    2 => 'actor_user_id',
    3 => 'action',
    4 => 'entity_type',
    5 => 'summary',
    6 => 'ip_address'
];
$orderBy = isset($columnsMap[$columnIndex]) ? $columnsMap[$columnIndex] : 'created_at';

// Base Query
$searchQuery = " ";
$params = [];
$types = "";

if ($searchValue != '') {
    $searchQuery .= " AND (a.summary LIKE ? OR a.action LIKE ? OR a.entity_type LIKE ? OR a.ip_address LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?) ";
    $searchParam = "%" . $searchValue . "%";
    for ($i = 0; $i < 7; $i++) {
        $params[] = $searchParam;
        $types .= "s";
    }
}

// Add custom filters to query
if ($filterAction != '') {
    $searchQuery .= " AND a.action = ? ";
    $params[] = $filterAction;
    $types .= "s";
}
if ($filterEntity != '') {
    $searchQuery .= " AND a.entity_type = ? ";
    $params[] = $filterEntity;
    $types .= "s";
}
if ($filterUser != '') {
    $searchQuery .= " AND a.actor_user_id = ? ";
    $params[] = $filterUser;
    $types .= "i";
}
if ($filterDate != '') {
    $searchQuery .= " AND DATE(a.created_at) = ? ";
    $params[] = $filterDate;
    $types .= "s";
}

// Total number of records without filtering
$sel = $conn->query("SELECT count(*) as allcount FROM audit_logs");
$records = $sel->fetch_assoc();
$totalRecords = $records['allcount'];

// Total number of records with filtering
$stmtFilters = $conn->prepare("SELECT count(*) as allcount FROM audit_logs a LEFT JOIN users u ON a.actor_user_id = u.id WHERE 1=1 " . $searchQuery);
if ($stmtFilters && !empty($params)) {
    $stmtFilters->bind_param($types, ...$params);
    $stmtFilters->execute();
    $records = $stmtFilters->get_result()->fetch_assoc();
    $stmtFilters->close();
} else if (empty($params)) {
    $sel = $conn->query("SELECT count(*) as allcount FROM audit_logs a LEFT JOIN users u ON a.actor_user_id = u.id WHERE 1=1 " . $searchQuery);
    $records = $sel->fetch_assoc();
}
$totalRecordwithFilter = $records['allcount'];

// Fetch records
$empQuery = "SELECT a.*, u.first_name, u.last_name, u.username, u.email 
             FROM audit_logs a 
             LEFT JOIN users u ON a.actor_user_id = u.id 
             WHERE 1=1 " . $searchQuery . " 
             ORDER BY $orderBy $columnSortOrder LIMIT ?, ?";

$params[] = $row;
$params[] = $rowperpage;
$types .= "ii";

$stmt = $conn->prepare($empQuery);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $empRecords = $stmt->get_result();
} else {
    // Fallback if prepare fails
    echo json_encode(['error' => 'Query preparation failed: ' . $conn->error]);
    exit;
}

$data = [];
$defaultAvatar = 'assets/images/profile/user-1.jpg'; // Verify path if needed

while ($row = $empRecords->fetch_assoc()) {

    // Checkbox column
    $checkbox = '<div class="form-check"><input class="form-check-input row-checkbox" type="checkbox" value="' . $row['id'] . '"></div>';

    // Formatting Action Badge
    $actionClass = 'bg-light-secondary text-secondary';
    $action = strtolower($row['action']);
    if (strpos($action, 'create') !== false)
        $actionClass = 'bg-light-info text-info';
    elseif (strpos($action, 'update') !== false)
        $actionClass = 'bg-light-success text-success';
    elseif (strpos($action, 'delete') !== false)
        $actionClass = 'bg-light-danger text-danger';
    elseif (strpos($action, 'login') !== false)
        $actionClass = 'bg-light-primary text-primary';
    $actionBadge = '<span class="badge ' . $actionClass . ' rounded-pill px-3 shadow-sm">' . ucfirst($row['action']) . '</span>';

    // Formatting Entity Badge
    $entityClass = 'bg-light-secondary text-secondary';
    $entity = strtolower($row['entity_type']);
    if ($entity == 'users')
        $entityClass = 'bg-light-warning text-warning';
    elseif ($entity == 'roles')
        $entityClass = 'bg-light-info text-info';
    $entityBadge = '<span class="badge ' . $entityClass . ' rounded-pill px-3 shadow-sm">' . ucfirst($row['entity_type']) . '</span>';

    // User info formatting
    $avatar = $defaultAvatar;
    $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
    if (empty($fullName))
        $fullName = 'System / Unknown';
    $email = $row['email'] ?? ($row['actor_user_id'] ? 'User ID: ' . $row['actor_user_id'] : 'N/A');

    $userInfo = '
    <div class="d-flex align-items-center">
        <img src="' . $avatar . '" alt="user" class="user-avatar me-2" onerror="this.src=\'' . $defaultAvatar . '\'">
        <div>
            <h6 class="mb-0">' . htmlspecialchars($fullName) . '</h6>
            <small class="text-muted">' . htmlspecialchars($email) . '</small>
        </div>
    </div>';

    // View Details Button
    // We encode the meta json string safely into the data attribute so JS can parse it
    $metaJson = htmlspecialchars($row['meta'] ?? '{}', ENT_QUOTES, 'UTF-8');

    $actionButtons = "
        <button class='btn btn-action view-details shadow-sm' 
            data-id='" . $row['id'] . "'
            data-timestamp='" . $row['created_at'] . "'
            data-user='" . htmlspecialchars($fullName, ENT_QUOTES) . "'
            data-action='" . htmlspecialchars($row['action'], ENT_QUOTES) . "'
            data-entity='" . htmlspecialchars($row['entity_type'], ENT_QUOTES) . "'
            data-ip='" . htmlspecialchars($row['ip_address'], ENT_QUOTES) . "'
            data-agent='" . htmlspecialchars($row['user_agent'] ?? '', ENT_QUOTES) . "'
            data-summary='" . htmlspecialchars($row['summary'], ENT_QUOTES) . "'
            data-meta='" . $metaJson . "'>
            <i class='ti ti-eye fs-5 me-1'></i>
        </button>
    ";

    $data[] = [
        "checkbox" => $checkbox,
        "timestamp" => '<div class="d-flex align-items-center small text-muted"><i class="ti ti-clock me-1 text-primary opacity-75"></i>' . $row['created_at'] . '</div>',
        "user" => $userInfo,
        "action" => $actionBadge,
        "entity" => $entityBadge,
        "summary" => htmlspecialchars($row['summary']),
        "ip_address" => htmlspecialchars($row['ip_address']),
        "actions" => $actionButtons
    ];
}

$stmt->close();
$conn->close();

$response = [
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
];

echo json_encode($response);
