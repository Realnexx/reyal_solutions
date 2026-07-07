<?php
require_once '../components/auth_check_api.php';
require_once '../../models/blog_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// DataTables server-side processing for blog posts
$requestData = $_REQUEST;

// ---- Total count (excluding soft-deleted) ----
$conn = getDBConnection();
$totalDataResult = $conn->query("SELECT COUNT(*) as count FROM blog_posts WHERE is_deleted = 0");
$totalData = ($totalDataResult) ? (int)$totalDataResult->fetch_assoc()['count'] : 0;

// ---- Build the filterable count query ----
$sql = "SELECT COUNT(*) as count FROM blog_posts b LEFT JOIN users u ON b.user_id = u.id WHERE b.is_deleted = 0";
$params = [];
$types = "";

// Global search box
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (b.title LIKE ? OR b.excerpt LIKE ? OR b.content LIKE ? OR b.category LIKE ? OR b.tags LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)";
    $params = array_fill(0, 8, "%$searchValue%");
    $types = "ssssssss";
}

// Status filter (custom, sent from the page's dropdown)
if (!empty($requestData['status_filter'])) {
    $sql .= " AND b.status = ?";
    $params[] = $requestData['status_filter'];
    $types .= "s";
}
// Category filter (custom)
if (!empty($requestData['category_filter'])) {
    $sql .= " AND b.category = ?";
    $params[] = $requestData['category_filter'];
    $types .= "s";
}
// Author filter (custom)
if (!empty($requestData['author_filter'])) {
    $sql .= " AND b.user_id = ?";
    $params[] = (int)$requestData['author_filter'];
    $types .= "i";
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    emitEmpty($requestData, $totalData);
    $conn->close();
    exit;
}

if (!empty($params)) {
    if ($stmt->bind_param($types, ...$params) === false) {
        emitEmpty($requestData, $totalData);
        $stmt->close();
        $conn->close();
        exit;
    }
}
$stmt->execute();
$result = $stmt->get_result();
$totalFiltered = ($result) ? (int)$result->fetch_assoc()['count'] : 0;
$stmt->close();

// ---- Build the data query ----
$sql = "SELECT b.*, u.first_name, u.last_name, u.username
        FROM blog_posts b
        LEFT JOIN users u ON b.user_id = u.id
        WHERE b.is_deleted = 0";

$params = [];
$types = "";

if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (b.title LIKE ? OR b.excerpt LIKE ? OR b.content LIKE ? OR b.category LIKE ? OR b.tags LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)";
    $params = array_fill(0, 8, "%$searchValue%");
    $types = "ssssssss";
}
if (!empty($requestData['status_filter'])) {
    $sql .= " AND b.status = ?";
    $params[] = $requestData['status_filter'];
    $types .= "s";
}
if (!empty($requestData['category_filter'])) {
    $sql .= " AND b.category = ?";
    $params[] = $requestData['category_filter'];
    $types .= "s";
}
if (!empty($requestData['author_filter'])) {
    $sql .= " AND b.user_id = ?";
    $params[] = (int)$requestData['author_filter'];
    $types .= "i";
}

// Ordering — map DataTables column index to a real column
$columns = [
    'b.title',
    'b.category',
    'b.status',
    'u.first_name',
    'b.published_at',
    'b.views_count',
    'b.comments_count',
    'b.id',
];
if (isset($requestData['order'][0]['column']) && isset($columns[$requestData['order'][0]['column']])) {
    $columnIndex = $requestData['order'][0]['column'];
    $direction = $requestData['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    $sql .= " ORDER BY " . $columns[$columnIndex] . " $direction";
} else {
    $sql .= " ORDER BY b.published_at DESC, b.created_at DESC";
}

// Pagination
if (isset($requestData['start']) && $requestData['length'] != -1) {
    $sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    emitEmpty($requestData, $totalData, $totalFiltered);
    $conn->close();
    exit;
}

if (!empty($params)) {
    if ($stmt->bind_param($types, ...$params) === false) {
        emitEmpty($requestData, $totalData, $totalFiltered);
        $stmt->close();
        $conn->close();
        exit;
    }
}
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    emitEmpty($requestData, $totalData, $totalFiltered);
    $stmt->close();
    $conn->close();
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    // ---- Title (with featured image thumbnail) ----
    $thumb = '';
    if (!empty($row['featured_image'])) {
        $thumb = '<img src="' . htmlspecialchars($row['featured_image']) . '" alt="" class="blog-thumb me-2" />';
    }
    $titleHtml = '<div class="d-flex align-items-center">' . $thumb .
                 '<a href="#" class="text-primary fw-semibold view-blog" data-id="' . $row['id'] . '">' .
                 htmlspecialchars($row['title']) . '</a></div>';

    // ---- Category badge ----
    $categoryBadge = '<span class="badge bg-light-info text-info">' . htmlspecialchars($row['category']) . '</span>';

    // ---- Status badge ----
    $statusClass = 'bg-light-secondary text-secondary';
    switch ($row['status']) {
        case 'published':
            $statusClass = 'bg-light-success text-success';
            break;
        case 'draft':
            $statusClass = 'bg-light-warning text-warning';
            break;
        case 'scheduled':
            $statusClass = 'bg-light-info text-info';
            break;
        case 'archived':
            $statusClass = 'bg-light-danger text-danger';
            break;
    }
    $statusBadge = '<span class="badge ' . $statusClass . ' rounded-pill px-3">' . ucfirst($row['status']) . '</span>';

    // ---- Author ----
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

    // ---- Published date ----
    $dateValue = !empty($row['published_at']) ? $row['published_at'] : $row['created_at'];
    $dateHtml = '<div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar me-1 text-danger opacity-75"></i>' . date('Y-m-d', strtotime($dateValue)) . '</div>';

    // ---- Views & comments ----
    $viewsHtml = '<span class="badge bg-light-primary text-primary"><i class="ti ti-eye me-1"></i>' . number_format((int)$row['views_count']) . '</span>';
    $commentsHtml = '<span class="badge bg-light-secondary text-secondary"><i class="ti ti-message-2 me-1"></i>' . (int)$row['comments_count'] . '</span>';

    // ---- Actions dropdown ----
    $actionItems = '';
    if (hasPermission('blog.view')) {
        $actionItems .= '<li><a class="dropdown-item view-blog" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>';
    }
    if (hasPermission('blog.edit')) {
        $actionItems .= '<li><a class="dropdown-item edit-blog" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>';
    }
    if (hasPermission('blog.duplicate')) {
        $actionItems .= '<li><a class="dropdown-item duplicate-blog" href="#" data-id="' . $row['id'] . '"><i class="ti ti-copy fs-6 me-2"></i>Duplicate</a></li>';
    }
    if (hasPermission('blog.delete')) {
        $actionItems .= '<li><a class="dropdown-item text-danger delete-blog" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>';
    }

    if (empty($actionItems)) {
        $actions = '<span class="text-danger small">Restricted</span>';
    } else {
        $actions = '<div class="dropdown">
                        <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="blogActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="ti ti-settings fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="blogActions' . $row['id'] . '">' .
            $actionItems .
            '</ul>
                      </div>';
    }

    $data[] = [
        $titleHtml,
        $categoryBadge,
        $statusBadge,
        $authorHtml,
        $dateHtml,
        $viewsHtml,
        $commentsHtml,
        $actions,
    ];
}

$conn->close();

$response = [
    "draw" => intval($requestData['draw']),
    "recordsTotal" => $totalData,
    "recordsFiltered" => $totalFiltered,
    "data" => $data,
];

ob_clean();
flush();
echo json_encode($response);

/**
 * Emit an empty (but valid) DataTables response.
 */
function emitEmpty($requestData, $totalData = 0, $totalFiltered = 0) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw" => intval($requestData['draw']),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data" => [],
    ]);
}
