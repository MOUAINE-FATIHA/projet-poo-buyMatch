<?php
session_start();
require_once '../classes/Organizer.php';

if($_POST){
    $org = new Organizer($_SESSION['user_id'],'','','','organizer');
    $org->createMatch(
        $_SESSION['user_id'],
        $_POST['team1'],
        $_POST['team2'],
        $_POST['date'],
        $_POST['venue'],
        $_POST['p1'],$_POST['p2'],$_POST['p3']
    );
    echo "Match envoyé pour validation";
}
?>
