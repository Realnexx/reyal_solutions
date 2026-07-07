<?php
require_once __DIR__ . '/core/config/database.php';
require_once __DIR__ . '/models/integrations_model.php';

echo "Testing Integration CRUD\n----------------------\n";

// 1. Create
$data = [
    'type' => 'email',
    'name' => 'Mailchimp',
    'description' => 'Email marketing and automation testing.',
    'api_key' => 'test_key_123',
    'api_secret' => 'test_secret_456',
    'is_active' => 1
];
$id = createIntegration($data);
echo "1. Created integration with ID: " . ($id ? $id : "FAILED") . "\n";

// 2. Read Single
if ($id) {
    $int = getIntegrationById($id);
    echo "2. Read integration: " . ($int ? $int['name'] . " (Status: " . $int['status'] . ")" : "FAILED") . "\n";
}

// 3. Toggle Status
if ($id) {
    $toggled = toggleIntegrationStatus($id, 0);
    echo "3. Toggled status to inactive: " . ($toggled ? "SUCCESS" : "FAILED") . "\n";
    $int = getIntegrationById($id);
    echo "   New Status: " . $int['status'] . " (is_active: " . $int['is_active'] . ")\n";
}

// 4. Update
if ($id) {
    $updateData = [
        'name' => 'Mailchimp (Updated)',
        'api_key' => 'new_key_789'
    ];
    $updated = updateIntegration($id, $updateData);
    echo "4. Updated name and api_key: " . ($updated ? "SUCCESS" : "FAILED") . "\n";
    $int = getIntegrationById($id);
    echo "   New Name: " . $int['name'] . ", New Key: " . $int['api_key'] . "\n";
}

// 5. Read All
$all = getAllIntegrations();
echo "5. Total integrations in DB: " . count($all) . "\n";

// 6. Delete
if ($id) {
    $deleted = deleteIntegration($id);
    echo "6. Deleted integration: " . ($deleted ? "SUCCESS" : "FAILED") . "\n";
}

echo "Done.\n";
?>
