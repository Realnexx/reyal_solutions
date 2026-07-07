<?php
require_once __DIR__ . '/../../core/config/database.php';
$conn = getDBConnection();
$stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, entity, entity_id, details, ip_address, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
if (!$stmt) {
    echo "PREPARE ERROR: " . $conn->error . "\n";
} else {
    echo "Prepare successful!\n";
}
