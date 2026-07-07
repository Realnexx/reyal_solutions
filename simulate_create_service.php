<?php
// Simulate create_service action
$_POST['action'] = 'create_service';
$_POST['name'] = 'Test Service JSON';
$_POST['description'] = 'Test Description';
$_POST['features'] = "Feature 1\nFeature 2";
$_POST['category'] = 'Web Development';
$_POST['pricing_type'] = 'Fixed Price';
$_POST['price'] = '1000.50';
$_POST['duration'] = '1 week';
$_POST['status'] = 'Active';

// Mock session
session_start();
$_SESSION['user_id'] = 1;

// Include models
require_once 'core/config/database.php';
require_once 'models/services_model.php';
require_once 'core/helpers/functions.php';

$data = [
    'name' => $_POST['name'],
    'description' => $_POST['description'],
    'features' => $_POST['features'],
    'category' => $_POST['category'],
    'pricing_type' => $_POST['pricing_type'],
    'price' => $_POST['price'],
    'duration' => $_POST['duration'],
    'status' => $_POST['status'],
    'image' => ''
];

$id = createService($data);
if ($id) {
    echo "Success! Service ID: $id\n";
} else {
    echo "Failed to create service.\n";
}
?>
