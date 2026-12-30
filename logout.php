<?php
session_start();
require_once 'includes/db.php';
if(isset($_SESSION['username'])) siem_log($conn,'INFO','LOGOUT',"User logged out: {$_SESSION['username']}",'');
session_destroy();
header('Location: /vulnapp/login.php');
exit;
