<?php
namespace toaster;
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
}
?>

<?php
session_destroy();//this entire file is dedicated to this line of code
header("Location: ../pages/home.php");
?>
