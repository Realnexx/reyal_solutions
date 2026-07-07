<?php
require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

$conn = getDBConnection();

if (!hasPermission('media.view')) {
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

// Datatable parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$row = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage = isset($_POST['length']) ? intval($_POST['length']) : 10;
$columnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$columnName = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'created_at';
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

// Custom filters
$filterCategory = isset($_POST['category_filter']) ? $_POST['category_filter'] : '';
$filterDate = isset($_POST['date_filter']) ? $_POST['date_filter'] : '';
$filterSort = isset($_POST['sort_filter']) ? $_POST['sort_filter'] : '';

// Map datatable columns to database columns
$columnsMap = [
    0 => 'original_name',
    1 => 'category',
    2 => 'file_size',
    3 => 'created_at',
    4 => 'uploaded_by'
];

$orderBy = $columnsMap[$columnIndex] ?? 'created_at';
if ($filterSort != '') {
    if ($filterSort == 'name_asc') { $orderBy = 'original_name'; $columnSortOrder = 'asc'; }
    elseif ($filterSort == 'name_desc') { $orderBy = 'original_name'; $columnSortOrder = 'desc'; }
    elseif ($filterSort == 'size_desc') { $orderBy = 'file_size'; $columnSortOrder = 'desc'; }
    elseif ($filterSort == 'size_asc') { $orderBy = 'file_size'; $columnSortOrder = 'asc'; }
    elseif ($filterSort == 'desc') { $orderBy = 'created_at'; $columnSortOrder = 'desc'; }
}

// Base Query
$searchQuery = " ";
if ($searchValue != '') {
    $searchQuery .= " AND (m.original_name LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR m.description LIKE '%" . $conn->real_escape_string($searchValue) . "%') ";
}

if ($filterCategory != '' && !in_array($filterCategory, ['All Types', 'Select a category'])) {
    $searchQuery .= " AND m.category = '" . $conn->real_escape_string(strtolower($filterCategory)) . "' ";
}

if ($filterDate != '' && $filterDate != 'All Time' && $filterDate != 'All Dates') {
    if ($filterDate == 'today') $searchQuery .= " AND DATE(m.created_at) = CURDATE() ";
    elseif ($filterDate == 'week') $searchQuery .= " AND m.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
    elseif ($filterDate == 'month') $searchQuery .= " AND m.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) ";
    elseif ($filterDate == 'quarter') $searchQuery .= " AND m.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY) ";
}

// Total number of records without filtering
$sel = $conn->query("SELECT count(*) as allcount FROM media WHERE is_deleted = 0");
$records = $sel->fetch_assoc();
$totalRecords = $records ? $records['allcount'] : 0;

// Total number of records with filtering
$sel = $conn->query("SELECT count(*) as allcount FROM media m WHERE m.is_deleted = 0" . $searchQuery);
$records = $sel->fetch_assoc();
$totalRecordwithFilter = $records ? $records['allcount'] : 0;

// Fetch records
$empQuery = "SELECT m.*, u.username as uploader_name 
             FROM media m 
             LEFT JOIN users u ON m.uploaded_by = u.id 
             WHERE m.is_deleted = 0" . $searchQuery . " 
             ORDER BY $orderBy $columnSortOrder LIMIT " . $row . "," . $rowperpage;

$empRecords = $conn->query($empQuery);
$data = [];

while ($row = $empRecords->fetch_assoc()) {
    // Format size
    $size = $row['file_size'];
    if ($size >= 1048576) $size = round($size / 1048576, 2) . ' MB';
    elseif ($size >= 1024) $size = round($size / 1024, 2) . ' KB';
    else $size = $size . ' bytes';

    // File Preview / Icon
    $isImage = strpos($row['file_type'], 'image/') === 0;
    $preview = '';
    if ($isImage) {
        $preview = '<div class="d-flex align-items-center">
                        <img src="../' . $row['file_path'] . '" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                        <span class="text-truncate" style="max-width: 200px;">' . htmlspecialchars($row['original_name']) . '</span>
                    </div>';
    } else {
        $icon = 'ti-file-text';
        if (strpos($row['file_type'], 'pdf') !== false) $icon = 'ti-file-description';
        $preview = '<div class="d-flex align-items-center">
                        <div class="bg-light-primary text-primary rounded d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <i class="ti ' . $icon . ' fs-5"></i>
                        </div>
                        <span class="text-truncate" style="max-width: 200px;">' . htmlspecialchars($row['original_name']) . '</span>
                    </div>';
    }

    // Category Badge
    $catClass = 'bg-light-secondary text-secondary';
    if ($row['category'] == 'images') $catClass = 'bg-light-primary text-primary';
    elseif ($row['category'] == 'documents') $catClass = 'bg-light-info text-info';
    elseif ($row['category'] == 'videos') $catClass = 'bg-light-warning text-warning';
    
    $categoryBadge = '<span class="badge ' . $catClass . ' rounded-pill px-3">' . ucfirst($row['category']) . '</span>';

    $actionButtons = "<div class='btn-group gap-2'>";
    $actionButtons .= "
        <button class='btn btn-action view-details shadow-sm' 
            data-id='" . $row['id'] . "'
            data-name='" . htmlspecialchars($row['original_name'], ENT_QUOTES) . "'
            data-path='../" . $row['file_path'] . "'
            data-size='" . $size . "'
            data-date='" . date('M d, Y', strtotime($row['created_at'])) . "'>
            <i class='ti ti-eye'></i>
        </button>";
    
    if (hasPermission('media.delete')) {
        $actionButtons .= "
            <button class='btn btn-action delete-media shadow-sm' data-id='" . $row['id'] . "' style='background: linear-gradient(135deg, #ff5d5d 0%, #ff3434 100%);'>
                <i class='ti ti-trash'></i>
            </button>";
    }
    $actionButtons .= "</div>";

    $data[] = [
        "name" => $preview,
        "category" => $categoryBadge,
        "size" => '<span class="text-muted small fw-bold">' . $size . '</span>',
        "date" => '<div class="small text-muted"><i class="ti ti-calendar me-1"></i>' . date('M d, Y', strtotime($row['created_at'])) . '</div>',
        "uploader" => '<div class="d-flex align-items-center"><i class="ti ti-user me-1 text-primary opacity-50"></i>' . htmlspecialchars($row['uploader_name'] ?? 'System') . '</div>',
        "actions" => $actionButtons,
        // Raw data for card rendering
        "raw_path" => '../' . $row['file_path'],
        "raw_name" => $row['original_name'],
        "raw_type" => $row['file_type']
    ];
}

$conn->close();

$response = [
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
];

echo json_encode($response);
