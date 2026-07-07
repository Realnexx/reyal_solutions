<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/reyal_solutions/admin/actions/get_tasks_meta.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
echo $response;
?>
