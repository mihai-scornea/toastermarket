<?php
namespace toaster;
include ("../classes/utilities/deletors.php");


session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
}
$database = new database('localhost', 'root', '', 'toaster_market');
$current_time =new \DateTime();
$current_time = $current_time->format('Y-m-d H:i:s');
$user = new User(0, '', User::get_username_from_id($database, $_SESSION["user_id"]), $_POST["password"],0,$current_time);
if ($user->login($database) == 1) {

  deletors::delete_user($database, $_SESSION['user_id']);
  \session_destroy();
  header("Location: ../pages/home.php");
}
  else{
    header("Location: ../pages/delete_account.php?id=1");
  }
?>
