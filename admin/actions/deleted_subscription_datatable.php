<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../core/helpers/functions.php';
require_once '../../models/subscription_model.php';

header('Content-Type: application/json');

// DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$order = isset($_POST['order']) ? $_POST['order'] : array();
$columns = isset($_POST['columns']) ? $_POST['columns'] : array();

// Build the query
$conn = getDBConnection();

// Base query for deleted subscriptions
$sql = "SELECT s.id, s.customer_name, sp.name as plan_name, sp.price as plan_price, s.start_date, s.end_date, s.status, s.created_at, s.deleted_at
        FROM subscriptions s
        LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
        WHERE s.is_deleted = 1";

// Count query for total records
$countSql = "SELECT COUNT(*) as count
             FROM subscriptions s
             LEFT JOIN subscription_plans sp ON s.plan_id = sp.id
             WHERE s.is_deleted = 1";

// Add search filter
$searchValue = isset($_POST['search']['value']) ? trim($_POST['search']['value']) : '';
if (!empty($searchValue)) {
    $sql .= " AND (s.customer_name LIKE ? OR sp.name LIKE ? OR s.status LIKE ?)";
    $countSql .= " AND (s.customer_name LIKE ? OR sp.name LIKE ? OR s.status LIKE ?)";
    
    $searchParam = '%' . $searchValue . '%';
    $searchParams = [$searchParam, $searchParam, $searchParam];
}

// Add ordering
$orderBy = " ORDER BY s.deleted_at DESC"; // Default order by deleted date
if (count($order) > 0) {
    $orderBy = " ORDER BY ";
    for ($i = 0; $i < count($order); $i++) {
        $columnIdx = intval($order[$i]['column']);
        $requestColumn = $columns[$columnIdx];
        $columnName = $requestColumn['data'];
        
        if ($i > 0) {
            $orderBy .= ", ";
        }
        
        switch ($columnName) {
            case 'customer_name':
                $orderBy .= "s.customer_name " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            case 'plan_name':
                $orderBy .= "sp.name " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            case 'start_date':
                $orderBy .= "s.start_date " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            case 'end_date':
                $orderBy .= "s.end_date " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            case 'status':
                $orderBy .= "s.status " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            case 'deleted_at':
                $orderBy .= "s.deleted_at " . ($order[$i]['dir'] === 'asc' ? 'ASC' : 'DESC');
                break;
            default:
                $orderBy .= "s.deleted_at DESC"; // Default
        }
    }
}

// Final query with limit
$sql .= $orderBy . " LIMIT ?, ?";

// Prepare and execute count query
$countStmt = $conn->prepare($countSql);
if (!empty($searchValue)) {
    $countStmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRecords = $countResult->fetch_assoc()['count'];
$countStmt->close();

// Prepare and execute main query
$stmt = $conn->prepare($sql);
if (!empty($searchValue)) {
    $searchParam = '%' . $searchValue . '%';
    $stmt->bind_param("ssii", $searchParam, $searchParam, $searchParam, $start, $length);
} else {
    $stmt->bind_param("ii", $start, $length);
}
$stmt->execute();
$result = $stmt->get_result();

// Format the data
$data = array();
while ($row = $result->fetch_assoc()) {
    // Format the subscription data for display
    $customerName = htmlspecialchars($row['customer_name']);
    $planName = htmlspecialchars($row['plan_name']);
    $planPrice = $row['plan_price'] ? '$' . number_format($row['plan_price'], 2) : 'N/A';
    $startDate = $row['start_date'];
    $endDate = $row['end_date'];
    $status = ucfirst($row['status']);
    $deletedAt = $row['deleted_at'] ? date('M j, Y', strtotime($row['deleted_at'])) : 'N/A';
    
    // Status badge styling
    $statusClass = '';
    switch (strtolower($row['status'])) {
        case 'active':
            $statusClass = 'text-success';
            break;
        case 'pending':
            $statusClass = 'text-warning';
            break;
        case 'cancelled':
        case 'expired':
            $statusClass = 'text-danger';
            break;
        default:
            $statusClass = 'text-muted';
    }
    
    // Format plan display
    $planDisplay = $planName . ' (' . $planPrice . ')';
    
    // Actions dropdown
    $actions = '
    <div class="dropdown">
      <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="subscriptionActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
        Actions
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="subscriptionActions' . $row['id'] . '">
        <li><a class="dropdown-item view-deleted-subscription" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
        <li><a class="dropdown-item text-success restore-subscription" href="#" data-id="' . $row['id'] . '"><i class="ti ti-refresh fs-6 me-2"></i>Restore</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger delete-permanently" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete Permanently</a></li>
      </ul>
    </div>';
    
    $data[] = array(
        htmlspecialchars($customerName),
        $planDisplay,
        $startDate,
        $endDate,
        '<span class="' . $statusClass . '">' . $status . '</span>',
        $deletedAt,
        $actions
    );
}

$stmt->close();
$conn->close();

// Return JSON response
echo json_encode(array(
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords, // This would be filtered count if using search
    "data" => $data
));