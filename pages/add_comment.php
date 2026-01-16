<?php
session_start();
require_once '../classes/Buyer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyer = new Buyer($_SESSION['user_id'], '', '', '', 'buyer');
    $buyer->leaveComment($_POST['match_id'], $_POST['comment']);
}

header("Location: my_tickets.php");
exit;
