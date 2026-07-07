<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../models/inventory_model.php';

header('Content-Type: application/json');

$requestData = $_REQUEST;
$conn = getDBConnection();

// Base query for total count
$totalDataQuery = "SELECT COUNT(*) as count FROM inventory_products WHERE is_deleted = 0";
$totalDataResult = $conn->query($totalDataQuery);
$totalData = $totalDataResult->fetch_assoc()['count'];

// Base query for filtering
$sql = "SELECT p.*, c.name as category_name 
        FROM inventory_products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.is_deleted = 0";

$params = [];
$types = "";

// Search filter
if (!empty($requestData['search']['value'])) {
    $searchValue = $requestData['search']['value'];
    $sql .= " AND (p.name LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)";
    $searchParam = "%$searchValue%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

// Category filter
if (!empty($requestData['category'])) {
    $sql .= " AND p.category_id = ?";
    $params[] = $requestData['category'];
    $types .= "i";
}

// Status filter
if (!empty($requestData['status'])) {
    $status = $requestData['status'];
    if ($status === 'active') {
        $sql .= " AND p.is_active = 1";
    } elseif ($status === 'inactive') {
        $sql .= " AND p.is_active = 0";
    } elseif ($status === 'low_stock') {
        $sql .= " AND p.stock_quantity <= p.min_stock_level AND p.stock_quantity > 0";
    } elseif ($status === 'out_of_stock') {
        $sql .= " AND p.stock_quantity = 0";
    }
}

// Get filtered count
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalFiltered = $stmt->get_result()->num_rows;

// Ordering
$columns = ['p.name', 'p.sku', 'category_name', 'p.cost_price', 'p.selling_price', 'p.stock_quantity', 'p.is_active', 'p.id'];
if (isset($requestData['order'][0]['column'])) {
    $sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir'];
} else {
    $sql .= " ORDER BY p.created_at DESC";
}

// Pagination
if (isset($requestData['start']) && $requestData['length'] != -1) {
    $sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);
}

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $stockBadge = '';
    if ($row['stock_quantity'] == 0) {
        $stockBadge = '<span class="badge bg-danger">Out of Stock</span>';
    } elseif ($row['stock_quantity'] <= $row['min_stock_level']) {
        $stockBadge = '<span class="badge bg-warning">Low Stock (' . $row['stock_quantity'] . ')</span>';
    } else {
        $stockBadge = '<span class="badge bg-success">' . $row['stock_quantity'] . ' in hand</span>';
    }
    
    $statusBadge = $row['is_active'] ? 
        '<span class="badge bg-light-success text-success rounded-pill px-3 shadow-sm">Active</span>' : 
        '<span class="badge bg-light-danger text-danger rounded-pill px-3 shadow-sm">Inactive</span>';

    // Get primary image
    $imgStmt = $conn->prepare("SELECT image_path FROM inventory_product_images WHERE product_id = ? AND is_primary = 1 LIMIT 1");
    $imgStmt->bind_param("i", $row['id']);
    $imgStmt->execute();
    $imgRes = $imgStmt->get_result();
    $imgPath = ($imgRes && $imgRes->num_rows > 0) ? '../' . $imgRes->fetch_assoc()['image_path'] : 'assets/images/products/default.jpg';
    $imgStmt->close();

    $productHtml = '<div class="d-flex align-items-center">
                        <img src="' . $imgPath . '" alt="product" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover; border: 1px solid #eee;">
                        <div>
                            <h6 class="fw-semibold mb-0">' . htmlspecialchars($row['name']) . '</h6>
                            <small class="text-muted">' . htmlspecialchars(substr($row['description'], 0, 30)) . (strlen($row['description']) > 30 ? '...' : '') . '</small>
                        </div>
                    </div>';

    $actionItems = '<li><a class="dropdown-item view-inventory" href="#" data-id="' . $row['id'] . '"><i class="ti ti-eye fs-6 me-2"></i>View Details</a></li>';
    
    if (hasPermission('inventory.edit')) {
        $actionItems .= '<li><a class="dropdown-item restock-product" href="#" data-id="' . $row['id'] . '"><i class="ti ti-plus fs-6 me-2 text-primary"></i>Restock</a></li>';
        $actionItems .= '<li><a class="dropdown-item adjust-stock" href="#" data-id="' . $row['id'] . '"><i class="ti ti-adjustments fs-6 me-2 text-warning"></i>Adjust Stock</a></li>';
        $actionItems .= '<li><hr class="dropdown-divider"></li>';
        $actionItems .= '<li><a class="dropdown-item edit-inventory" href="#" data-id="' . $row['id'] . '"><i class="ti ti-edit fs-6 me-2"></i>Edit Product</a></li>';
    }

    $actionItems .= '<li><a class="dropdown-item view-history" href="#" data-id="' . $row['id'] . '"><i class="ti ti-history fs-6 me-2 text-info"></i>Stock History</a></li>';
    
    if (hasPermission('inventory.delete')) {
        $actionItems .= '<li><hr class="dropdown-divider"></li>
                         <li><a class="dropdown-item text-danger delete-inventory" href="#" data-id="' . $row['id'] . '"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>';
    }

    $actions = '<div class="dropdown">
                    <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="inventoryActions' . $row['id'] . '" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-settings fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="inventoryActions' . $row['id'] . '">' .
                    $actionItems .
                    '</ul>
                </div>';

    $nestedData = [];
    $nestedData[] = $productHtml;
    $nestedData[] = '<span class="fw-bold text-dark">' . htmlspecialchars($row['sku']) . '</span>';
    $nestedData[] = htmlspecialchars($row['category_name'] ?: 'Uncategorized');
    $nestedData[] = '&#8369;' . number_format($row['cost_price'], 2);
    $nestedData[] = '&#8369;' . number_format($row['selling_price'], 2);
    $nestedData[] = $stockBadge;
    $nestedData[] = $statusBadge;
    $nestedData[] = $actions;
    
    $data[] = $nestedData;
}

$json_data = [
    "draw"            => intval($requestData['draw']),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
];

echo json_encode($json_data);
$conn->close();
