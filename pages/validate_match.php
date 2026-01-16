<?php
session_start();
require_once '../classes/Admin.php';

$admin = new Admin(0,'','','','admin');
$admin->validateMatch($_GET['id'], $_GET['s']);

header("Location: admin_dashboard.php");
