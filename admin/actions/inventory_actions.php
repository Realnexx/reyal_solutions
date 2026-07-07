<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../models/inventory_model.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_next_sku':
        if (!hasPermission('inventory.view')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $conn = getDBConnection();
        $productId = $_GET['id'] ?? null;
        
        // SKU is global
        $res = $conn->query("SELECT MAX(id) as max_id FROM inventory_products");
        $nextId = ($res->fetch_assoc()['max_id'] ?? 0) + 1;
        $sku = 'PRD-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        
        // Batch is per product
        if ($productId) {
            $batchRes = $conn->query("SELECT COUNT(*) as batch_count FROM inventory_batches WHERE product_id = $productId");
            $nextBatchId = ($batchRes->fetch_assoc()['batch_count'] ?? 0) + 1;
        } else {
            // For new products, it's always the first batch
            $nextBatchId = 1;
        }
        $batch = 'BAT-' . str_pad($nextBatchId, 5, '0', STR_PAD_LEFT);
        
        echo json_encode(['success' => true, 'sku' => $sku, 'batch' => $batch]);
        $conn->close();
        break;

    case 'get_stats':
        if (!hasPermission('inventory.view')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $stats = getInventoryStats();
        echo json_encode(['success' => true, 'stats' => $stats]);
        break;

    case 'add_product':
        if (!hasPermission('inventory.create')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $data = [
            'name' => $_POST['name'],
            'sku' => $_POST['sku'],
            'category_id' => !empty($_POST['category_id']) ? intval($_POST['category_id']) : null,
            'description' => $_POST['description'],
            'cost_price' => floatval($_POST['cost_price']),
            'selling_price' => floatval($_POST['selling_price']),
            'stock_quantity' => intval($_POST['stock_quantity']),
            'min_stock_level' => intval($_POST['min_stock_level']),
            'batch_number' => $_POST['batch_number'] ?? '',
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        $productId = addInventoryProduct($data);
        if ($productId) {
            // Handle image uploads
            if (!empty($_FILES['images'])) {
                $uploadDir = '../../assets/images/products/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                    if ($_FILES['images']['error'][$key] === 0) {
                        $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                        $filename = $productId . '_' . time() . '_' . $key . '.' . $ext;
                        if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                            addProductImage($productId, 'assets/images/products/' . $filename, ($key === 0 ? 1 : 0));
                        }
                    }
                }
            }
            echo json_encode(['success' => true, 'message' => 'Product created successfully', 'product_id' => $productId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create product']);
        }
        break;

    case 'get_product':
        if (!hasPermission('inventory.view')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $id = $_GET['id'];
        $product = getInventoryProductById($id);
        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        break;

    case 'update_product':
        if (!hasPermission('inventory.edit')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $id = intval($_POST['id']);
        $data = [
            'name' => $_POST['name'],
            'sku' => $_POST['sku'],
            'category_id' => !empty($_POST['category_id']) ? intval($_POST['category_id']) : null,
            'description' => $_POST['description'],
            'cost_price' => floatval($_POST['cost_price']),
            'selling_price' => floatval($_POST['selling_price']),
            'stock_quantity' => intval($_POST['stock_quantity']),
            'min_stock_level' => intval($_POST['min_stock_level']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        if (updateInventoryProduct($id, $data)) {
             // Handle new images if any
             if (!empty($_FILES['new_images'])) {
                $uploadDir = '../../assets/images/products/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                foreach ($_FILES['new_images']['tmp_name'] as $key => $tmpName) {
                    if ($_FILES['new_images']['error'][$key] === 0) {
                        $ext = pathinfo($_FILES['new_images']['name'][$key], PATHINFO_EXTENSION);
                        $filename = $id . '_' . time() . '_' . $key . '.' . $ext;
                        if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                            addProductImage($id, 'assets/images/products/' . $filename, 0);
                        }
                    }
                }
            }
            echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update product']);
        }
        break;

    case 'delete_product':
        if (!hasPermission('inventory.delete')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $id = $_POST['id'];
        $result = deleteInventoryProduct($id);
        echo json_encode(['success' => $result, 'message' => $result ? 'Product deleted successfully' : 'Failed to delete product']);
        break;

    case 'restock':
        if (!hasPermission('inventory.edit')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $productId = $_POST['product_id'];
        $data = [
            'batch_number' => $_POST['batch_number'] ?? 'BAT-' . time(),
            'quantity' => intval($_POST['quantity']),
            'cost_price' => floatval($_POST['cost_price']),
            'expiry_date' => !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null,
            'supplier' => $_POST['supplier'] ?? '',
            'remarks' => $_POST['remarks'] ?? 'Stock replenishment'
        ];
        
        if ($data['quantity'] <= 0) {
            echo json_encode(['success' => false, 'message' => 'Quantity must be greater than zero']);
            break;
        }
        
        $result = restockProduct($productId, $data);
        echo json_encode(['success' => $result, 'message' => $result ? 'Stock restocked successfully' : 'Failed to restock product']);
        break;

    case 'adjust':
        if (!hasPermission('inventory.edit')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $productId = $_POST['product_id'];
        $data = [
            'quantity' => intval($_POST['quantity']),
            'batch_id' => $_POST['batch_id'] ?? null,
            'remarks' => $_POST['remarks'] ?? 'Manual adjustment'
        ];
        
        if ($data['quantity'] == 0) {
            echo json_encode(['success' => false, 'message' => 'Adjustment quantity cannot be zero']);
            break;
        }
        
        $result = adjustStock($productId, $data);
        echo json_encode(['success' => $result, 'message' => $result ? 'Stock adjusted successfully' : 'Failed to adjust stock']);
        break;

    case 'get_stock_history':
        if (!hasPermission('inventory.view')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $productId = $_GET['id'];
        $logs = getStockLogs($productId);
        
        // Format logs for display
        $formattedLogs = array_map(function($log) {
            $typeClass = [
                'restock' => 'text-success',
                'sale' => 'text-danger',
                'adjustment' => 'text-warning',
                'damage' => 'text-danger',
                'return' => 'text-info',
                'initial' => 'text-primary'
            ][$log['type']] ?? '';
            
            return [
                'date' => date('M d, Y h:i A', strtotime($log['created_at'])),
                'type' => '<span class="fw-bold ' . $typeClass . '">' . ucfirst($log['type']) . '</span>',
                'change' => ($log['quantity_change'] > 0 ? '+' : '') . $log['quantity_change'],
                'new_total' => $log['new_quantity'],
                'batch' => $log['batch_number'] ?? '-',
                'user' => $log['creator_name'] ?? 'System',
                'remarks' => htmlspecialchars($log['remarks'])
            ];
        }, $logs);
        
        echo json_encode(['success' => true, 'logs' => $formattedLogs]);
        break;

    case 'get_batches':
        if (!hasPermission('inventory.view')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $productId = $_GET['id'];
        $batches = getProductBatches($productId);
        echo json_encode(['success' => true, 'batches' => $batches]);
        break;

    case 'delete_image':
        if (!hasPermission('inventory.edit')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $imageId = $_POST['image_id'];
        $path = deleteProductImage($imageId);
        if ($path && file_exists('../../' . $path)) unlink('../../' . $path);
        echo json_encode(['success' => true]);
        break;

    case 'set_primary_image':
        if (!hasPermission('inventory.edit')) die(json_encode(['success' => false, 'message' => 'Permission denied']));
        $imageId = $_POST['image_id'];
        $productId = $_POST['product_id'];
        $result = setPrimaryImage($productId, $imageId);
        echo json_encode(['success' => $result]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
