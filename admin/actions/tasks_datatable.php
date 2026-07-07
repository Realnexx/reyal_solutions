<?php
require_once __DIR__ . '/../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

$conn = getDBConnection();
header('Content-Type: application/json');

// Datatable parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$row = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage = isset($_POST['length']) ? intval($_POST['length']) : 10;
$columnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$columnName = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'created_at';
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

// Custom filters
$filterStatus = $_POST['status_filter'] ?? '';
$filterPriority = $_POST['priority_filter'] ?? '';
$filterDate = $_POST['date_filter'] ?? '';
$groupFilter = $_POST['group_filter'] ?? '';
$assigneeFilter = $_POST['assignee_filter'] ?? '';
$projectFilter = $_POST['project_filter'] ?? '';

// Map datatable columns to database columns
$columnsMap = [
    'title' => 'title',
    'project' => 'project_name',
    'assignee' => 'assignee_name',
    'status' => 'status',
    'priority' => 'priority',
    'due_date' => 'due_date',
    'created_at' => 'created_at'
];

$orderBy = $columnsMap[$columnName] ?? 'created_at';

// Search Query
$searchQuery = " WHERE is_deleted = 0 ";

if ($searchValue != '') {
    $searchQuery .= " AND (title LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR project_name LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR assignee_name LIKE '%" . $conn->real_escape_string($searchValue) . "%') ";
}
if ($filterDate != '') {
    $searchQuery .= " AND DATE(created_at) = '" . $conn->real_escape_string($filterDate) . "' ";
}
if ($groupFilter === 'todo') {
    $searchQuery .= " AND status != 'Done' ";
} elseif ($groupFilter === 'completed') {
    $searchQuery .= " AND status = 'Done' ";
}
if ($assigneeFilter != '') {
    $searchQuery .= " AND assignee_name = '" . $conn->real_escape_string($assigneeFilter) . "' ";
}
if ($projectFilter != '') {
    $searchQuery .= " AND (project_name = '" . $conn->real_escape_string($projectFilter) . "' OR project_id = '" . $conn->real_escape_string($projectFilter) . "') ";
}
if ($filterStatus != '') {
    $searchQuery .= " AND status = '" . $conn->real_escape_string($filterStatus) . "' ";
}
if ($filterPriority != '') {
    $searchQuery .= " AND priority = '" . $conn->real_escape_string($filterPriority) . "' ";
}

// Total records
$sel = $conn->query("SELECT count(*) as allcount FROM tasks WHERE is_deleted = 0");
$records = $sel->fetch_assoc();
$totalRecords = $records['allcount'] ?? 0;

// Total records with filter
$sel = $conn->query("SELECT count(*) as allcount FROM tasks " . $searchQuery);
$records = $sel->fetch_assoc();
$totalRecordwithFilter = $records['allcount'] ?? 0;

// Fetch records
$empQuery = "SELECT *, 
            (SELECT COUNT(*) FROM task_updates WHERE task_id = tasks.id) as updates_count,
            (SELECT COUNT(*) FROM accomplishments WHERE (title = tasks.title OR title = CONCAT(LEFT(tasks.title, 57), '...')) AND is_deleted = 0) as is_accomplished
            FROM tasks " . $searchQuery . " ORDER BY " . $orderBy . " " . $columnSortOrder . " LIMIT " . $row . "," . $rowperpage;
$empRecords = $conn->query($empQuery);
$data = [];

while ($t = $empRecords->fetch_assoc()) {
    $data[] = [
        "id" => $t['id'],
        "title" => $t['title'],
        "project" => $t['project_name'],
        "project_id" => $t['project_id'] ?? 0,
        "assignee" => $t['assignee_name'],
        "status" => $t['status'],
        "priority" => $t['priority'],
        "due_date" => $t['due_date'],
        "timeline" => $t['timeline'],
        "description" => $t['description'],
        "updates_count" => $t['updates_count'] ?? 0,
        "is_accomplished" => intval($t['is_accomplished']) > 0,
        "created_at" => $t['created_at']
    ];
}

$conn->close();

$response = [
    "draw" => intval($draw),
    "iTotalRecords" => intval($totalRecords),
    "iTotalDisplayRecords" => intval($totalRecordwithFilter),
    "aaData" => $data,
    "debug_sql" => $empQuery // Debugging SQL
];

// Clean any buffer to prevent invalid JSON
if (ob_get_length()) ob_clean();
echo json_encode($response);
?>
