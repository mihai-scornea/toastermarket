<?php
namespace toaster;
include ("../classes/utilities/deletors.php");

echo 'test';

session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
}


$database = new database('localhost', 'root', '', 'toaster_market');

if(!item::check_if_user_has_item($database, $_GET['item_id'], $_SESSION['user_id'])){
  header('Location: ../pages/home.php');
}
  else{

  deletors::delete_item($database, $_GET['item_id']);
  header("Location: ../pages/home.php");
}
?>
