<?php
require_once 'models/setting_model.php';

$settings = [
    'site_name' => 'Reyal Solutions',
    'site_description' => 'Professional solutions for your business needs',
    'timezone' => 'EST',
    'date_format' => 'm/d/Y',
    'currency' => 'USD',
    'maintenance_mode' => '1',
    'registration_enabled' => '1',
    'company_name' => 'Reyal Solutions Inc.',
    'company_email' => 'info@reyalsolutions.com',
    'company_phone' => '+1 (555) 123-4567',
    'tax_id' => 'TAX-123456789',
    'company_address' => "123 Business Street, Suite 100\nNew York, NY 10001",
    'company_city' => 'New York',
    'company_state' => 'NY',
    'company_country' => 'US'
];

foreach ($settings as $key => $value) {
    updateSystemSetting($key, $value, 1);
    echo "Set $key to $value\n";
}
?>
