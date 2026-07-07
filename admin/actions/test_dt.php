<?php 
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'admin';

$_POST['draw']=1; 
$_POST['start']=0; 
$_POST['length']=10; 
$_POST['search']['value']=''; 
require 'tasks_datatable.php'; 
?>
