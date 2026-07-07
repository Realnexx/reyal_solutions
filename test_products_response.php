<?php
session_start(); // Start session to allow auth

// Simulate the POST request that DataTables sends
$_POST['draw'] = 1;
$_POST['start'] = 0;
$_POST['length'] = 10;
$_POST['search'] = ['value' => ''];
$_POST['action'] = 'datatable'; // Add the action parameter

// Manually set a session to simulate login (for testing purposes)
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['logged_in'] = true;

// Include the file and capture output
ob_start();
include 'admin/actions/products_datatable.php';
$response = ob_get_contents();
ob_end_clean();

// Check if it's valid JSON
header('Content-Type: text/plain');
echo "Raw Response:\n";
echo $response;
echo "\n\n";

// Test if it's valid JSON
$json_data = json_decode($response, true);
if (json_last_error() === JSON_ERROR_NONE) {
    echo "JSON is valid!\n";
    echo "Decoded data type: " . gettype($json_data) . "\n";
    if (is_array($json_data)) {
        echo "Keys: " . implode(', ', array_keys($json_data)) . "\n";
        if (isset($json_data['error'])) {
            echo "Error in response: " . $json_data['error'] . "\n";
        }
    }
} else {
    echo "JSON Error: " . json_last_error_msg() . "\n";
    echo "Response length: " . strlen($response) . " characters\n";
    
    // Look for any extra output that might be corrupting the JSON
    $lines = explode("\n", $response);
    echo "Number of lines in response: " . count($lines) . "\n";
    for ($i = 0; $i < min(10, count($lines)); $i++) {
        echo "Line " . ($i+1) . ": [" . trim($lines[$i]) . "]\n";
    }
}
?>