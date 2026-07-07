<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all inventory products with their categories
 */
function getAllInventoryProducts($category_id = null, $status = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT p.*, c.name as category_name, 
            (SELECT image_path FROM inventory_product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
            FROM inventory_products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.is_deleted = 0";
    
    $params = [];
    $types = "";
    
    if ($category_id) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }
    
    if ($status) {
        if ($status === 'active') $sql .= " AND p.is_active = 1";
        elseif ($status === 'inactive') $sql .= " AND p.is_active = 0";
        elseif ($status === 'low_stock') $sql .= " AND p.stock_quantity <= p.min_stock_level AND p.stock_quantity > 0";
        elseif ($status === 'out_of_stock') $sql .= " AND p.stock_quantity = 0";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    $conn->close();
    return $products;
}

/**
 * Get a single inventory product with its images
 */
function getInventoryProductById($id) {
    $conn = getDBConnection();
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM inventory_products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ? AND p.is_deleted = 0";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if ($product) {
        // Get latest batch number
        $batchRes = $conn->query("SELECT batch_number FROM inventory_batches WHERE product_id = $id ORDER BY created_at DESC LIMIT 1");
        $product['latest_batch'] = ($batchRes && $batchRes->num_rows > 0) ? $batchRes->fetch_assoc()['batch_number'] : 'N/A';
        
        // Get images
        $imgSql = "SELECT id, image_path, is_primary FROM inventory_product_images WHERE product_id = ?";
        $imgStmt = $conn->prepare($imgSql);
        $imgStmt->bind_param("i", $id);
        $imgStmt->execute();
        $imgResult = $imgStmt->get_result();
        $product['images'] = [];
        while ($imgRow = $imgResult->fetch_assoc()) {
            $product['images'][] = $imgRow;
        }
    }
    
    $conn->close();
    return $product;
}

/**
 * Add a new inventory product
 */
function addInventoryProduct($data) {
    $conn = getDBConnection();
    
    $sql = "INSERT INTO inventory_products (name, sku, category_id, description, cost_price, selling_price, stock_quantity, min_stock_level, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisddiii", 
        $data['name'], 
        $data['sku'], 
        $data['category_id'], 
        $data['description'], 
        $data['cost_price'], 
        $data['selling_price'], 
        $data['stock_quantity'], 
        $data['min_stock_level'],
        $data['is_active']
    );
    
    $result = $stmt->execute();
    $newId = $conn->insert_id;
    
    if ($result && $data['stock_quantity'] > 0) {
        // Create initial batch if batch number provided
        $batchId = null;
        if (!empty($data['batch_number'])) {
            $batchSql = "INSERT INTO inventory_batches (product_id, batch_number, quantity_received, quantity_remaining, cost_price) VALUES (?, ?, ?, ?, ?)";
            $batchStmt = $conn->prepare($batchSql);
            $batchStmt->bind_param("isiid", $newId, $data['batch_number'], $data['stock_quantity'], $data['stock_quantity'], $data['cost_price']);
            $batchStmt->execute();
            $batchId = $conn->insert_id;
            $batchStmt->close();
        }

        // Log initial stock
        $userId = $_SESSION['user_id'] ?? null;
        $logSql = "INSERT INTO inventory_stock_logs (product_id, batch_id, type, quantity_change, new_quantity, remarks, created_by) VALUES (?, ?, 'initial', ?, ?, 'Initial stock entry', ?)";
        $logStmt = $conn->prepare($logSql);
        $logStmt->bind_param("iiiii", $newId, $batchId, $data['stock_quantity'], $data['stock_quantity'], $userId);
        $logStmt->execute();
        $logStmt->close();
    }
    
    $conn->close();
    return $result ? $newId : false;
}

/**
 * Restock a product with a new batch
 */
function restockProduct($productId, $data) {
    $conn = getDBConnection();
    $conn->begin_transaction();
    
    try {
        // 1. Create Batch
        $batchSql = "INSERT INTO inventory_batches (product_id, batch_number, quantity_received, quantity_remaining, cost_price, expiry_date, supplier_info) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
        $batchStmt = $conn->prepare($batchSql);
        $batchStmt->bind_param("isiidss", $productId, $data['batch_number'], $data['quantity'], $data['quantity'], $data['cost_price'], $data['expiry_date'], $data['supplier']);
        $batchStmt->execute();
        $batchId = $conn->insert_id;
        
        // 2. Update Product Total Stock
        $updateSql = "UPDATE inventory_products SET stock_quantity = stock_quantity + ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ii", $data['quantity'], $productId);
        $updateStmt->execute();
        
        // 3. Get New Total
        $totalRes = $conn->query("SELECT stock_quantity FROM inventory_products WHERE id = $productId");
        $newTotal = $totalRes->fetch_assoc()['stock_quantity'];
        
        // 4. Log the transaction
        $userId = $_SESSION['user_id'] ?? null;
        $logSql = "INSERT INTO inventory_stock_logs (product_id, batch_id, type, quantity_change, new_quantity, reference_no, remarks, created_by) 
                   VALUES (?, ?, 'restock', ?, ?, ?, ?, ?)";
        $logStmt = $conn->prepare($logSql);
        $logStmt->bind_param("iiiissi", $productId, $batchId, $data['quantity'], $newTotal, $data['batch_number'], $data['remarks'], $userId);
        $logStmt->execute();
        
        $conn->commit();
        $conn->close();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        $conn->close();
        return false;
    }
}

/**
 * Adjust stock manually (damage, loss, etc.)
 */
function adjustStock($productId, $data) {
    $conn = getDBConnection();
    $conn->begin_transaction();
    
    try {
        $qtyChange = intval($data['quantity']); // can be negative
        $batchId = !empty($data['batch_id']) ? intval($data['batch_id']) : null;
        
        // 1. Update Product Total Stock
        $updateSql = "UPDATE inventory_products SET stock_quantity = stock_quantity + ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ii", $qtyChange, $productId);
        $updateStmt->execute();
        
        // 2. Update Batch if specified
        if ($batchId) {
            $batchUpdateSql = "UPDATE inventory_batches SET quantity_remaining = quantity_remaining + ? WHERE id = ? AND product_id = ?";
            $batchUpdateStmt = $conn->prepare($batchUpdateSql);
            $batchUpdateStmt->bind_param("iii", $qtyChange, $batchId, $productId);
            $batchUpdateStmt->execute();
        }
        
        // 3. Get New Total
        $totalRes = $conn->query("SELECT stock_quantity FROM inventory_products WHERE id = $productId");
        $newTotal = $totalRes->fetch_assoc()['stock_quantity'];
        
        // 4. Log the transaction
        $userId = $_SESSION['user_id'] ?? null;
        $logSql = "INSERT INTO inventory_stock_logs (product_id, batch_id, type, quantity_change, new_quantity, remarks, created_by) 
                   VALUES (?, ?, 'adjustment', ?, ?, ?, ?)";
        $logStmt = $conn->prepare($logSql);
        $logStmt->bind_param("iiiisi", $productId, $batchId, $qtyChange, $newTotal, $data['remarks'], $userId);
        $logStmt->execute();
        
        $conn->commit();
        $conn->close();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        $conn->close();
        return false;
    }
}

/**
 * Get stock history logs
 */
function getStockLogs($productId) {
    $conn = getDBConnection();
    $sql = "SELECT l.*, u.username as creator_name, b.batch_number 
            FROM inventory_stock_logs l 
            LEFT JOIN users u ON l.created_by = u.id 
            LEFT JOIN inventory_batches b ON l.batch_id = b.id 
            WHERE l.product_id = ? 
            ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $logs = [];
    while($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    $conn->close();
    return $logs;
}

/**
 * Get batches for a product
 */
function getProductBatches($productId) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM inventory_batches WHERE product_id = ? AND quantity_remaining > 0 ORDER BY expiry_date ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $batches = [];
    while($row = $result->fetch_assoc()) {
        $batches[] = $row;
    }
    $conn->close();
    return $batches;
}

/**
 * Update an inventory product
 */
function updateInventoryProduct($id, $data) {
    $conn = getDBConnection();
    
    $sql = "UPDATE inventory_products SET 
            name = ?, sku = ?, category_id = ?, description = ?, 
            cost_price = ?, selling_price = ?, stock_quantity = ?, 
            min_stock_level = ?, is_active = ? 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisddiiii", 
        $data['name'], 
        $data['sku'], 
        $data['category_id'], 
        $data['description'], 
        $data['cost_price'], 
        $data['selling_price'], 
        $data['stock_quantity'], 
        $data['min_stock_level'],
        $data['is_active'],
        $id
    );
    
    $result = $stmt->execute();
    $conn->close();
    return $result;
}

/**
 * Delete (soft delete) an inventory product
 */
function deleteInventoryProduct($id) {
    $conn = getDBConnection();
    $sql = "UPDATE inventory_products SET is_deleted = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $conn->close();
    return $result;
}

/**
 * Manage product images
 */
function addProductImage($productId, $path, $isPrimary = 0) {
    $conn = getDBConnection();
    
    // If setting as primary, unset other primary images for this product
    if ($isPrimary) {
        $conn->query("UPDATE inventory_product_images SET is_primary = 0 WHERE product_id = $productId");
    }
    
    $sql = "INSERT INTO inventory_product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $productId, $path, $isPrimary);
    $result = $stmt->execute();
    $conn->close();
    return $result;
}

function deleteProductImage($imageId) {
    $conn = getDBConnection();
    // Get path to delete file later if needed
    $sql = "SELECT image_path FROM inventory_product_images WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $imageId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row) {
        $delSql = "DELETE FROM inventory_product_images WHERE id = ?";
        $delStmt = $conn->prepare($delSql);
        $delStmt->bind_param("i", $imageId);
        $delStmt->execute();
    }
    $conn->close();
    return $row ? $row['image_path'] : false;
}

/**
 * Get inventory statistics
 */
function getInventoryStats() {
    $conn = getDBConnection();
    
    $stats = [
        'total_items' => 0,
        'total_value' => 0,
        'low_stock' => 0,
        'out_of_stock' => 0
    ];
    
    // Total items and value (based on cost price * quantity)
    $res1 = $conn->query("SELECT COUNT(*) as count, SUM(cost_price * stock_quantity) as total_value FROM inventory_products WHERE is_deleted = 0 AND is_active = 1");
    if ($row = $res1->fetch_assoc()) {
        $stats['total_items'] = $row['count'];
        $stats['total_value'] = $row['total_value'] ?: 0;
    }
    
    // Low stock
    $res2 = $conn->query("SELECT COUNT(*) as count FROM inventory_products WHERE is_deleted = 0 AND is_active = 1 AND stock_quantity <= min_stock_level AND stock_quantity > 0");
    if ($row = $res2->fetch_assoc()) {
        $stats['low_stock'] = $row['count'];
    }
    
    // Out of stock
    $res3 = $conn->query("SELECT COUNT(*) as count FROM inventory_products WHERE is_deleted = 0 AND is_active = 1 AND stock_quantity = 0");
    if ($row = $res3->fetch_assoc()) {
        $stats['out_of_stock'] = $row['count'];
    }
    
    $conn->close();
    return $stats;
}
