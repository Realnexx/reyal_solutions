<?php
require 'core/config/database.php';
require 'core/helpers/functions.php';
require 'models/role_model.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

$roles = getAllRolesWithCounts();
if ($roles === false) {
    echo "Query failed!\n";
} else {
    echo "Success! Found " . count($roles) . " roles\n";
    print_r($roles);
}
