<?php
require 'core/config/database.php';
$conn = getDBConnection();

$res = $conn->query("SELECT id, company_name, contact_name, email FROM clients LIMIT 5");
echo "Clients:\n";
while($row = $res->fetch_assoc()) {
    echo "- ID: " . $row['id'] . " | Company: " . $row['company_name'] . " | Contact: " . $row['contact_name'] . " | Email: " . $row['email'] . "\n";
}
$conn->close();
