<?php
require 'core/config/database.php';
$conn = getDBConnection();
$res = $conn->query("SELECT slug, name, category FROM permissions WHERE page_id IN (2, 17) OR category LIKE '%Dashboard%'");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
echo "Done.";
