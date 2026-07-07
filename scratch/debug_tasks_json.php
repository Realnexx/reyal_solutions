<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$_POST['draw'] = 1;
$_POST['start'] = 0;
$_POST['length'] = 10;
$_POST['order'] = [['column' => 0, 'dir' => 'desc']];
$_POST['columns'] = [['data' => 'created_at']];
$_POST['search'] = ['value' => ''];

include 'admin/actions/tasks_datatable.php';
?>
