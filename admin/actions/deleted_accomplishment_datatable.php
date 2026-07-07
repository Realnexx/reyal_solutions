<?php
require_once '../components/auth_check_api.php';
require_once '../../models/accomplishment_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

$canRestore    = hasPermission('accomplishments.restore');
$canHardDelete = hasPermission('accomplishments.force_delete');

// DataTables server-side processing
$requestData = $_REQUEST;

$conn = getDBConnection();

// Define columns for searching/sorting
$columns = array(
    0 => 'a.report_date',
    1 => 'p.name',
    2 => 'a.description',
    3 => 'a.solution',
    4 => 'a.status',
    5 => 'a.id'
);

// Get total records
$sql = "SELECT COUNT(a.id) as total FROM accomplishments a WHERE a.is_deleted = 1";
$query = $conn->query($sql);
if (!$query) {
    echo json_encode(["error" => "Total records query failed: " . $conn->error]);
    exit;
}
$row = $query->fetch_assoc();
$totalData = $row['total'];
$totalFiltered = $totalData;

// Base query with LEFT JOIN
$sql = "SELECT a.*, p.name as project_name 
        FROM accomplishments a 
        LEFT JOIN projects p ON a.project_id = p.id
        WHERE a.is_deleted = 1";

// Searching
if (!empty($requestData['search']['value'])) {
    $searchValue = $conn->real_escape_string($requestData['search']['value']);
    $sql .= " AND (a.description LIKE '%" . $searchValue . "%' ";
    $sql .= " OR a.solution LIKE '%" . $searchValue . "%' ";
    $sql .= " OR a.status LIKE '%" . $searchValue . "%' ";
    $sql .= " OR p.name LIKE '%" . $searchValue . "%')";
    
    // Get total filtered records
    $tempQuery = $conn->query($sql);
    if (!$tempQuery) {
        echo json_encode(["error" => "Filtered records query failed: " . $conn->error, "sql" => $sql]);
        exit;
    }
    $totalFiltered = $tempQuery->num_rows;
}

// Sorting
if (isset($requestData['order'])) {
    $sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir'];
} else {
    $sql .= " ORDER BY a.deleted_at DESC";
}

// Pagination
$sql .= " LIMIT " . $requestData['start'] . " ," . $requestData['length'];

$result = $conn->query($sql);
if (!$result) {
    echo json_encode(["error" => "Main query failed: " . $conn->error, "sql" => $sql]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    // Format status badge
    $statusText = $row['status'];
    $statusLower = strtolower($statusText);
    
    // Check if status is a percentage or purely numeric
    $isPercentage = (strpos($statusLower, '%') !== false || is_numeric($statusLower));
    
    if ($isPercentage) {
        // Extract numeric value for progress bar
        $percentValue = (int)filter_var($statusText, FILTER_SANITIZE_NUMBER_INT);
        $percentValue = max(0, min(100, $percentValue)); // Clamp between 0-100
        
        $statusBadge = '
            <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                <div class="progress flex-grow-1" style="height: 6px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: ' . $percentValue . '%" aria-valuenow="' . $percentValue . '" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <span class="small font-weight-bold text-primary">' . htmlspecialchars($statusText) . ($percentValue == (int)$statusText ? '%' : '') . '</span>
            </div>';
    } else {
        if ($statusLower === 'done' || $statusLower === 'active') {
            $statusClass = 'bg-light-success text-success';
        } else if ($statusLower === 'pending') {
            $statusClass = 'bg-light-warning text-warning';
        } else if ($statusLower === 'in progress') {
            $statusClass = 'bg-light-primary text-primary';
        } else {
            $statusClass = 'bg-light-danger text-danger';
        }
        $statusBadge = '<span class="badge ' . $statusClass . ' status-badge">' . htmlspecialchars($statusText) . '</span>';
    }
    
    // Format deleted date
    $deletedDate = $row['deleted_at'] ? date('M j, Y g:i A', strtotime($row['deleted_at'])) : 'N/A';
    
    // Format actions dropdown — respect permissions
    $dropdownItems = '';
    if ($canRestore) {
        $dropdownItems .= '<li><a class="dropdown-item text-success restore-accomplishment" href="#" data-id="' . $row['id'] . '"><i class="ti ti-refresh fs-6 me-2"></i>Restore</a></li>';
    }
    if ($canHardDelete) {
        $dropdownItems .= '<li><a class="dropdown-item text-danger hard-delete-accomplishment" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Hard Delete</a></li>';
    }

    if (empty($dropdownItems)) {
        $actions = '<span class="text-secondary small">No Access</span>';
    } else {
        $actions = '<div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="deletedAccomplishmentActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                          Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="deletedAccomplishmentActions' . $row['id'] . '">
                          ' . $dropdownItems . '
                        </ul>
                      </div>';
    }
    
    $data[] = [
        date('M j, Y', strtotime($row['report_date'])),
        htmlspecialchars($row['project_name'] ?: 'No Project', ENT_QUOTES, 'UTF-8'),
        htmlspecialchars(substr($row['description'], 0, 50) . (strlen($row['description']) > 50 ? '...' : ''), ENT_QUOTES, 'UTF-8'),
        htmlspecialchars(substr($row['solution'], 0, 50) . (strlen($row['solution']) > 50 ? '...' : ''), ENT_QUOTES, 'UTF-8'),
        $statusBadge,
        $actions
    ];
}

$conn->close();

$json_data = array(
    "draw"            => intval($requestData['draw']),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
);

echo json_encode($json_data);
