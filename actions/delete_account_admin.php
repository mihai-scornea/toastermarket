<?php
namespace toaster;
include ("../classes/utilities/deletors.php");


session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
}

if(!isset($_GET['user_id'])){
    header("Location: ../pages/home.php");
}

$database = new database('localhost', 'root', '', 'toaster_market');

if(!User::check_if_user_exists($database, $_GET['user_id'])){
  header('Location: home.php');
}

if($_SESSION['is_admin']!=1){
    header("Location: ../pages/home.php");
}


deletors::delete_user($database, $_GET['user_id']);

header("Location: ../pages/home.php");
?>
