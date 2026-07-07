<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("
    SELECT u.id as user_id, u.username, u.email as user_email, c.id as client_id, c.company_name 
    FROM users u 
    LEFT JOIN clients c ON u.email = c.email 
    WHERE u.role_id = 16
");

echo "Users with Customer Role matched with Client table:\n";
while($row = $res->fetch_assoc()) {
    echo "- User: " . $row['username'] . " (" . $row['user_email'] . ") | Client ID: " . ($row['client_id'] ?? 'NULL') . " | Company: " . ($row['company_name'] ?? 'N/A') . "\n";
    if ($row['client_id']) {
        // Check projects
        $cId = $row['client_id'];
        $projRes = $conn->query("SELECT COUNT(*) FROM projects WHERE client_id = $cId");
        $projCount = $projRes->fetch_row()[0];
        // Check invoices
        $invRes = $conn->query("SELECT COUNT(*) FROM invoices WHERE client_id = $cId");
        $invCount = $invRes->fetch_row()[0];
        
        echo "  -> Projects: $projCount | Invoices: $invCount\n";
    }
}
$conn->close();
