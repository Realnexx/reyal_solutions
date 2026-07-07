<?php
require_once '../../../core/config/database.php';
require_once '../../../models/services_model.php';

header('Content-Type: application/json');

try {
    $services = getAllServices();
    // Filter only active services for the landing page
    $activeServices = array_filter($services, function($s) {
        return strtolower($s['status']) === 'active';
    });
    
    // Reset keys for JSON array
    $activeServices = array_values($activeServices);
    
    echo json_encode(['success' => true, 'services' => $activeServices]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
