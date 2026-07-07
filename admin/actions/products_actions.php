<?php
// Product-specific actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/product_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

// Get the action from the request
$action = $_POST['action'] ?? '';

// Debug logging
error_log('Product action received: ' . $action);

if ($action === 'create_product') {

    
    error_log('Create product: Processing request');
    
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $platformId = sanitizeInput($_POST['platform_id'] ?? 0, 'int');
    $categoryId = sanitizeInput($_POST['category_id'] ?? 0, 'int');
    $price = sanitizeInput($_POST['price'] ?? 0, 'float');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $quantity = sanitizeInput($_POST['quantity'] ?? 1, 'int');
    $orderNumber = sanitizeInput($_POST['order_number'] ?? '', 'string');
    $paymentType = sanitizeInput($_POST['payment_type'] ?? 'GCash', 'string');
    $orderStatus = sanitizeInput($_POST['order_status'] ?? 'Pending', 'string');
    $shipping = sanitizeInput($_POST['shipping'] ?? 0, 'float');
    $coupon = sanitizeInput($_POST['coupon'] ?? 0, 'float');
    $totalAmount = sanitizeInput($_POST['total_amount'] ?? 0, 'float');
    
    error_log("Create product: Received data - Name: $name, Platform ID: $platformId, Category ID: $categoryId, Price: $price, Commission Rate: $commissionRate");
    
    // Validate required fields
    if (empty($name)) {
        error_log('Create product: Product name is required');
        echo json_encode(['success' => false, 'message' => 'Product name is required']);
        exit;
    }
    
    if ($platformId <= 0) {
        error_log('Create product: Platform ID is required');
        echo json_encode(['success' => false, 'message' => 'Platform is required']);
        exit;
    }
    
    if ($price < 0) {
        error_log('Create product: Price cannot be negative');
        echo json_encode(['success' => false, 'message' => 'Price cannot be negative']);
        exit;
    }
    
    if ($commissionRate < 0 || $commissionRate > 100) {
        error_log('Create product: Invalid commission rate');
        echo json_encode(['success' => false, 'message' => 'Commission rate must be between 0 and 100']);
        exit;
    }
    
    // Create product
    $result = createProduct($name, $platformId, $categoryId, $price, $commissionRate, $quantity, $orderNumber, $paymentType, $orderStatus, $shipping, $coupon, $totalAmount);
    
    if ($result) {
        error_log("Create product: Successfully created product with ID: $result");
        
        // TikTok Integration (Platform ID 1)
        if ($platformId == 1) {
            $scriptPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR . 'tiktok_create_product.js';
            if (file_exists($scriptPath)) {
                $productDataJson = json_encode([
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'order_number' => $orderNumber,
                    'category_id' => $categoryId
                ]);
                
                $descriptorspec = array(
                    0 => array("pipe", "r"),  // stdin
                    1 => array("pipe", "w"),  // stdout
                    2 => array("pipe", "w")   // stderr
                );
                
                $process = proc_open("node " . escapeshellarg($scriptPath), $descriptorspec, $pipes);
                
                if (is_resource($process)) {
                    fwrite($pipes[0], $productDataJson);
                    fclose($pipes[0]);
                    
                    $stdout = stream_get_contents($pipes[1]);
                    fclose($pipes[1]);
                    
                    $stderr = stream_get_contents($pipes[2]);
                    fclose($pipes[2]);
                    
                    $return_value = proc_close($process);
                    
                    error_log('TikTok Sync Output: ' . $stdout);
                    if ($return_value !== 0) {
                        error_log('TikTok Sync Error: ' . $stderr);
                    }
                }
            }
        }
        
        echo json_encode(['success' => true, 'message' => 'Product created successfully', 'id' => $result]);
    } else {
        // More detailed error is stored by Product model in a global for debugging
        $debugError = $GLOBALS['PRODUCT_LAST_ERROR'] ?? null;
        error_log('Create product: Failed to create product. Debug error: ' . ($debugError ?: 'N/A'));

        echo json_encode([
            'success' => false,
            'message' => 'Failed to create product',
            'error_details' => $debugError
        ]);
    }
} elseif ($action === 'get_product') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    $product = getProductById($id);
    
    if ($product) {
        // Clean product name of multiple HTML encodings
        $productName = $product['name'];
        for ($i = 0; $i < 4; $i++) {
            $decoded = html_entity_decode($productName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $productName) break;
            $productName = $decoded;
        }
        $product['name'] = $productName;
        
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
} elseif ($action === 'update_product') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $name = sanitizeInput($_POST['name'] ?? '', 'string');
    $platformId = sanitizeInput($_POST['platform_id'] ?? 0, 'int');
    $categoryId = sanitizeInput($_POST['category_id'] ?? 0, 'int');
    $price = sanitizeInput($_POST['price'] ?? 0, 'float');
    $commissionRate = sanitizeInput($_POST['commission_rate'] ?? 0, 'float');
    $quantity = sanitizeInput($_POST['quantity'] ?? 1, 'int');
    $orderNumber = sanitizeInput($_POST['order_number'] ?? '', 'string');
    $paymentType = sanitizeInput($_POST['payment_type'] ?? 'GCash', 'string');
    $orderStatus = sanitizeInput($_POST['order_status'] ?? 'Pending', 'string');
    $shipping = sanitizeInput($_POST['shipping'] ?? 0, 'float');
    $coupon = sanitizeInput($_POST['coupon'] ?? 0, 'float');
    $totalAmount = sanitizeInput($_POST['total_amount'] ?? 0, 'float');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Product name is required']);
        exit;
    }
    
    if ($platformId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Platform is required']);
        exit;
    }
    
    if ($price < 0) {
        echo json_encode(['success' => false, 'message' => 'Price cannot be negative']);
        exit;
    }
    
    if ($commissionRate < 0 || $commissionRate > 100) {
        echo json_encode(['success' => false, 'message' => 'Commission rate must be between 0 and 100']);
        exit;
    }
    
    $result = updateProduct($id, $name, $platformId, $categoryId, $price, $commissionRate, $quantity, $orderNumber, $paymentType, $orderStatus, $shipping, $coupon, $totalAmount);
    
    if ($result) {
        // TikTok Integration (Platform ID 1)
        if ($platformId == 1) {
            $scriptPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR . 'tiktok_create_product.js';
            if (file_exists($scriptPath)) {
                $productDataJson = json_encode([
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'order_number' => $orderNumber,
                    'category_id' => $categoryId
                ]);
                
                $descriptorspec = array(
                    0 => array("pipe", "r"),  // stdin
                    1 => array("pipe", "w"),  // stdout
                    2 => array("pipe", "w")   // stderr
                );
                
                $process = proc_open("node " . escapeshellarg($scriptPath), $descriptorspec, $pipes);
                
                if (is_resource($process)) {
                    fwrite($pipes[0], $productDataJson);
                    fclose($pipes[0]);
                    
                    $stdout = stream_get_contents($pipes[1]);
                    fclose($pipes[1]);
                    
                    $stderr = stream_get_contents($pipes[2]);
                    fclose($pipes[2]);
                    
                    $return_value = proc_close($process);
                    
                    error_log('TikTok Sync Output: ' . $stdout);
                }
            }
        }
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update product']);
    }
} elseif ($action === 'restore_product') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    $result = restoreProduct($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore product']);
    }
} elseif ($action === 'get_filtered_stats') {
    $platform = sanitizeInput($_POST['platform'] ?? '', 'string');
    $orderStatus = sanitizeInput($_POST['order_status'] ?? '', 'string');
    $productName = $_POST['product_name'] ?? '';
    if (is_array($productName)) {
        foreach ($productName as $key => $val) {
            $productName[$key] = sanitizeInput($val, 'string');
        }
    } else {
        $productName = sanitizeInput($productName, 'string');
    }
    
    $stats = getProductStats($platform, $orderStatus, $productName);
    
    echo json_encode(['success' => true, 'stats' => $stats]);
    exit;
} elseif ($action === 'hard_delete_product') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    $result = hardDeleteProduct($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete product']);
    }
} elseif ($action === 'delete_product') {

    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    $result = deleteProduct($id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete product. Please try again.']);
    }
} else if ($action === 'get_tiktok_suggestions') {

    $keyword     = sanitizeInput($_POST['keyword'] ?? '', 'string');
    $projectRoot = dirname(__DIR__, 2);
    $scriptPath  = $projectRoot . DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR . 'tiktok_get_suggestions.js';

    if (file_exists($scriptPath)) {
        $escapedScript  = escapeshellarg($scriptPath);
        $escapedKeyword = escapeshellarg($keyword);
        $escapedCwd     = escapeshellarg($projectRoot);

        if (PHP_OS_FAMILY === 'Windows') {
            $command = "cmd /c cd /d {$escapedCwd} && node {$escapedScript} {$escapedKeyword} 2>nul";
        } else {
            $command = "cd {$escapedCwd} && node {$escapedScript} {$escapedKeyword} 2>/dev/null";
        }

        $output  = shell_exec($command);
        $decoded = $output ? json_decode($output, true) : null;

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            echo $output;
        } else {
            echo json_encode([]);
        }
    } else {
        echo json_encode([]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>