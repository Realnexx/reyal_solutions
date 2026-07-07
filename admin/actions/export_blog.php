<?php
/**
 * Export blog posts to CSV.
 *
 * Follows the same pattern as export_audit_logs.php:
 *  - Auth check via auth_check_api.php
 *  - Permission check (blog.export)
 *  - GET parameters for optional filters
 *  - Streams CSV directly to browser
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../components/auth_check_api.php';
require_once '../../models/blog_model.php';
require_once '../../core/helpers/functions.php';

// Permission gate
if (!hasPermission('blog.export')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

// Filters from GET (matching the page's filter dropdowns)
$statusFilter   = isset($_GET['status_filter'])   ? $_GET['status_filter']   : '';
$categoryFilter = isset($_GET['category_filter']) ? $_GET['category_filter'] : '';
$authorFilter   = isset($_GET['author_filter'])   ? $_GET['author_filter']   : '';

// Build query
$sql = "SELECT b.title, b.category, b.status, b.tags,
               CONCAT_WS(' ', u.first_name, u.last_name, u.username) AS author_name,
               b.published_at, b.created_at, b.views_count, b.comments_count, b.slug
        FROM blog_posts b
        LEFT JOIN users u ON b.user_id = u.id
        WHERE b.is_deleted = 0";

$params = [];
$types  = "";

if (!empty($statusFilter)) {
    $sql .= " AND b.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}
if (!empty($categoryFilter)) {
    $sql .= " AND b.category = ?";
    $params[] = $categoryFilter;
    $types .= "s";
}
if (!empty($authorFilter)) {
    $sql .= " AND b.user_id = ?";
    $params[] = (int)$authorFilter;
    $types .= "i";
}

$sql .= " ORDER BY b.published_at DESC, b.created_at DESC";

$conn = getDBConnection();
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query preparation failed']);
    exit;
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Stream CSV
$filename = 'blog_posts_' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header row
fputcsv($output, ['Title', 'Category', 'Status', 'Tags', 'Author', 'Published Date', 'Created Date', 'Views', 'Comments', 'Slug']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['title'],
        $row['category'],
        $row['status'],
        $row['tags'],
        $row['author_name'] ?: 'N/A',
        $row['published_at'] ?: '',
        $row['created_at'],
        $row['views_count'],
        $row['comments_count'],
        $row['slug'],
    ]);
}

fclose($output);
$stmt->close();
$conn->close();
exit;
