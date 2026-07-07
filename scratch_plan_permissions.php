<?php
require 'core/config/database.php';
$c = getDBConnection();
$r = $c->query("SELECT id, name FROM pages");
while($row = $r->fetch_assoc()) {
    echo $row['id'] . " - " . $row['name'] . "\n";
}
echo "\n--- PERMISSIONS ---\n";
$r2 = $c->query("SELECT slug, name FROM permissions");
while($row = $r2->fetch_assoc()) {
    echo $row['slug'] . " - " . $row['name'] . "\n";
}
