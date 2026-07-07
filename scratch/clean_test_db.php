<?php
require 'core/config/database.php';
$conn = getDBConnection();

$conn->query("DELETE FROM leads WHERE email LIKE 'testquote_%@example.com'");
$conn->query("DELETE FROM users WHERE email LIKE 'testquote_%@example.com'");

echo "Cleanup completed successfully!\n";
$conn->close();
