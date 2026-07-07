<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

$conn = getDBConnection();

// Custom filters from GET
$filterAction = isset($_GET['action_filter']) ? $_GET['action_filter'] : '';
$filterEntity = isset($_GET['entity_filter']) ? $_GET['entity_filter'] : '';
$filterUser = isset($_GET['user_filter']) ? $_GET['user_filter'] : '';
$filterDate = isset($_GET['date_filter']) ? $_GET['date_filter'] : '';

// Base Query
$searchQuery = " WHERE 1=1 ";
$params = [];
$types = "";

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

$query = "SELECT a.*, u.first_name, u.last_name, u.username, u.email 
          FROM audit_logs a 
          LEFT JOIN users u ON a.actor_user_id = u.id 
          $searchQuery 
          ORDER BY a.created_at DESC";

$stmt = $conn->prepare($query);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("Query preparation failed: " . $conn->error);
}

// Set CSV headers
$filename = "audit_logs_" . date('Y-m-d_H-i-s') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Set CSV column headers
fputcsv($output, ['ID', 'Timestamp', 'User', 'Username', 'Action', 'Entity', 'Summary', 'IP Address', 'User Agent', 'Details (JSON)']);

while ($row = $result->fetch_assoc()) {
    $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
    if (empty($fullName)) $fullName = 'System / Unknown';
    
    fputcsv($output, [
        $row['id'],
        $row['created_at'],
        $fullName,
        $row['username'] ?? 'N/A',
        ucfirst($row['action']),
        ucfirst($row['entity_type']),
        $row['summary'],
        $row['ip_address'],
        $row['user_agent'] ?? '',
        $row['meta'] ?? '{}'
    ]);
}

fclose($output);
$stmt->close();
$conn->close();

// Log the export action
// Note: We need a valid session for this, which we should have if they are redirected
if (isset($_SESSION['user_id'])) {
    addAuditLog(
        $_SESSION['user_id'], 
        'export', 
        'audit_logs', 
        0, 
        "Exported audit logs to CSV"
    );
}

exit;
