<?php
require_once __DIR__ . '/../core/config/database.php';
require_once __DIR__ . '/../core/helpers/functions.php';

/**
 * Get all products
 */
function getAllProducts() {
    $conn = getDBConnection();
    
    $sql = "SELECT p.*, pl.name as platform_name 
            FROM products p 
            LEFT JOIN platforms pl ON p.platform_id = pl.id 
            WHERE p.is_deleted = 0
            ORDER BY p.name";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $conn->close();
    return $products;
}

/**
 * Get product by ID
 */
function getProductById($id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT p.*, pl.name as platform_name, c.name as category_name 
                           FROM products p 
                           LEFT JOIN platforms pl ON p.platform_id = pl.id 
                           LEFT JOIN categories c ON p.category = c.id 
                           WHERE p.id = ? AND p.is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $product = null;
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    return $product;
}

/**
 * Create a new product
 *
 * On failure, a human-readable reason is stored in $GLOBALS['PRODUCT_LAST_ERROR']
 * so the controller layer can surface it in JSON (and thus in the browser console).
 */
function createProduct($name, $platformId, $categoryId, $price, $commissionRate, $quantity = 1, $orderNumber = null, $paymentType = 'GCash', $orderStatus = 'Pending', $shipping = 0, $coupon = 0, $totalAmount = 0) {
    // Sanitize inputs
    $name = sanitizeInput($name, 'string');
    $platformId = sanitizeInput($platformId, 'int');
    $categoryId = sanitizeInput($categoryId, 'int');
    $price = sanitizeInput($price, 'float');
    $commissionRate = sanitizeInput($commissionRate, 'float');
    $quantity = sanitizeInput($quantity, 'int');
    $orderNumber = sanitizeInput($orderNumber, 'string');
    $paymentType = sanitizeInput($paymentType, 'string');
    $orderStatus = sanitizeInput($orderStatus, 'string');
    $shipping = sanitizeInput($shipping, 'float');
    $coupon = sanitizeInput($coupon, 'float');
    $totalAmount = sanitizeInput($totalAmount, 'float');

    // Calculate initial total commission based on price and commission rate
    // e.g. if price = 100 and rate = 10, total_commission = 10
    $totalCommission = $price * ($commissionRate / 100.0);
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO products (name, platform_id, category, price, commission_rate, total_commission, quantity, order_number, payment_type, order_status, shipping, coupon, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        $errorMessage = "Product model: Prepare failed: " . $conn->error;
        error_log($errorMessage);
        $GLOBALS['PRODUCT_LAST_ERROR'] = $errorMessage;
        $conn->close();
        return false;
    }
    
    $bind_result = $stmt->bind_param("siidddisssddd", $name, $platformId, $categoryId, $price, $commissionRate, $totalCommission, $quantity, $orderNumber, $paymentType, $orderStatus, $shipping, $coupon, $totalAmount);
    
    if (!$bind_result) {
        $errorMessage = "Product model: Bind failed: " . $stmt->error;
        error_log($errorMessage);
        $GLOBALS['PRODUCT_LAST_ERROR'] = $errorMessage;
        $stmt->close();
        $conn->close();
        return false;
    }
    
    $execute_result = $stmt->execute();
    
    if (!$execute_result) {
        $errorMessage = "Product model: Execute failed: " . $stmt->error;
        error_log($errorMessage);
        $GLOBALS['PRODUCT_LAST_ERROR'] = $errorMessage;
        $stmt->close();
        $conn->close();
        return false;
    }
    
    // Clear last error and capture insert id
    unset($GLOBALS['PRODUCT_LAST_ERROR']);
    $insertId = $conn->insert_id;
    
    $stmt->close();
    $conn->close();
    
    return $insertId;
}

/**
 * Update an existing product
 */
function updateProduct($id, $name, $platformId, $categoryId, $price, $commissionRate, $quantity = 1, $orderNumber = null, $paymentType = 'GCash', $orderStatus = 'Pending', $shipping = 0, $coupon = 0, $totalAmount = 0) {
    // Sanitize inputs
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $platformId = sanitizeInput($platformId, 'int');
    $categoryId = sanitizeInput($categoryId, 'int');
    $price = sanitizeInput($price, 'float');
    $commissionRate = sanitizeInput($commissionRate, 'float');
    $quantity = sanitizeInput($quantity, 'int');
    $orderNumber = sanitizeInput($orderNumber, 'string');
    $paymentType = sanitizeInput($paymentType, 'string');
    $orderStatus = sanitizeInput($orderStatus, 'string');
    $shipping = sanitizeInput($shipping, 'float');
    $coupon = sanitizeInput($coupon, 'float');
    $totalAmount = sanitizeInput($totalAmount, 'float');

    // Recalculate total commission when price or commission rate changes
    $totalCommission = $price * ($commissionRate / 100.0);
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE products SET name = ?, platform_id = ?, category = ?, price = ?, commission_rate = ?, total_commission = ?, quantity = ?, order_number = ?, payment_type = ?, order_status = ?, shipping = ?, coupon = ?, total_amount = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("siidddisssdddi", $name, $platformId, $categoryId, $price, $commissionRate, $totalCommission, $quantity, $orderNumber, $paymentType, $orderStatus, $shipping, $coupon, $totalAmount, $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Delete a product
 */
function deleteProduct($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE products SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Permanently delete a product (hard delete)
 */
function hardDeleteProduct($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Restore a soft deleted product
 */
function restoreProduct($id) {
    // Sanitize input
    $id = sanitizeInput($id, 'int');
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE products SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}

/**
 * Get all platforms for product form
 */
function getAllPlatformsForProduct() {
    $conn = getDBConnection();
    
    $sql = "SELECT id, name FROM platforms WHERE is_deleted = 0 ORDER BY name";
    $result = $conn->query($sql);
    
    $platforms = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $platforms[] = $row;
        }
    }
    
    $conn->close();
    return $platforms;
}

/**
 * Get all categories for product form
 */
function getAllCategoriesForProduct() {
    $conn = getDBConnection();
    
    $sql = "SELECT id, name FROM categories WHERE is_deleted = 0 ORDER BY name";
    $result = $conn->query($sql);
    
    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    $conn->close();
    return $categories;
}

/**
 * Get unique product names for filter
 */
function getUniqueProductNames() {
    $conn = getDBConnection();
    
    $sql = "SELECT DISTINCT name FROM products WHERE is_deleted = 0 ORDER BY name";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $productName = $row['name'];
            // Decode potential multiple HTML encodings
            for ($i = 0; $i < 4; $i++) {
                $decoded = html_entity_decode($productName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($decoded === $productName) break;
                $productName = $decoded;
            }
            $products[] = $productName;
        }
    }
    
    $conn->close();
    return $products;
}
/**
 * Get product stats for dashboard cards
 */
function getProductStats($platform = '', $orderStatus = '', $productName = '') {
    $conn = getDBConnection();

    $stats = [
        'total_products'   => 0,
        'total_revenue'    => 0,
        'total_commission' => 0,
        'total_orders'     => 0,
        'pending_orders'   => 0,
        'delivered_orders' => 0,
    ];

    $sql = "SELECT
                COUNT(*) as total_products,
                COALESCE(SUM(p.total_amount), 0) as total_revenue,
                COALESCE(SUM(p.total_commission), 0) as total_commission,
                COALESCE(SUM(p.total_orders), 0) as total_orders,
                COALESCE(SUM(CASE WHEN p.order_status = 'Pending' THEN 1 ELSE 0 END), 0) as pending_orders,
                COALESCE(SUM(CASE WHEN p.order_status = 'Delivered' THEN 1 ELSE 0 END), 0) as delivered_orders
            FROM products p
            LEFT JOIN platforms pl ON p.platform_id = pl.id
            WHERE p.is_deleted = 0";

    $params = [];
    $types = "";

    if (!empty($platform)) {
        $sql .= " AND pl.name = ?";
        $params[] = $platform;
        $types .= "s";
    }

    if (!empty($orderStatus)) {
        $sql .= " AND p.order_status = ?";
        $params[] = $orderStatus;
        $types .= "s";
    }

    if (!empty($productName)) {
        if (is_array($productName)) {
            $placeholders = implode(',', array_fill(0, count($productName), '?'));
            $sql .= " AND p.name IN ($placeholders)";
            foreach ($productName as $name) {
                $params[] = $name;
                $types .= "s";
            }
        } else {
            $sql .= " AND p.name = ?";
            $params[] = $productName;
            $types .= "s";
        }
    }

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $row = $result->fetch_assoc()) {
            $stats = $row;
        }
        $stmt->close();
    }

    $conn->close();
    return $stats;
}
