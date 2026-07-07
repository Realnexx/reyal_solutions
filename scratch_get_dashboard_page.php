<?php
require 'core/config/database.php';
$c = getDBConnection();
$r = $c->query("SELECT id, name FROM pages WHERE name LIKE '%Dash%' OR name LIKE '%Home%' LIMIT 5");
while($w = $r->fetch_assoc()) print_r($w);
