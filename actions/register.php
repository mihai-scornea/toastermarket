<?php namespace toaster; ?>

<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: ../pages/ToDoList_page.php");
} ?>
<html>
<head>
    <title>
        Registering
    </title>
    <link rel="stylesheet" type="text/css" href="../pages/styles/RegisterLoginStyle.css">
</head>

<?php
include ("../classes/utilities/User.php");
include ("../classes/database/database.php");

$backButton = "<br><input type=\"submit\" class=\"btn\" value=\"Back\" <a href=\"#\" onclick=\"history.back();\"></a>";

$_SESSION["useremail"]=$_POST["useremail"];//these are used to keep the data in the fields if the register fails but fields up to this were ok
$_SESSION["username"]=$_POST["username"];
$_SESSION["password"]=$_POST["password"];
$_SESSION["password_confirmation"]=$_POST["password_confirmation"];

//A bunch of error checks, redirecting to the register page, sending some error IDs in order to display proper error messages
if(empty($_POST["useremail"])||strlen($_POST["useremail"])>40||strlen($_POST["useremail"])<6){//email not entered or not right size
    header("Location: ../pages/register_page.php?id=8");
}
else{
    if (empty($_POST["username"])) {//username not entered
        header("Location: ../pages/register_page.php?id=1");
    } else {
        if (strlen($_POST["username"])<6||strlen($_POST["username"])>16) {//username entered of invalid dimension
            header("Location: ../pages/register_page.php?id=2");
        } else {
            if (empty($_POST["password"])) {//password not entered
                header("Location: ../pages/register_page.php?id=3");
            } else {
                if (strlen($_POST["password"])<6||strlen($_POST["password"])>16) {//password entered of invalid dimension
                    header("Location: ../pages/register_page.php?id=4");
                } else {
                    if(empty($_POST["password_confirmation"])){//password confirmation not entered
                        header("Location: ../pages/register_page.php?id=5");
                    }
                    else{
                        if(!($_POST["password"] == $_POST["password_confirmation"])){//password and password confirmation
                            header("Location: ../pages/register_page.php?id=6");
                        }
                        else{

                            $current_time =new \DateTime();
                            $current_time = $current_time->format('Y-m-d H:i:s');
                            $user = new User(0, strtolower($_POST["useremail"]), strtolower($_POST["username"]), $_POST["password"],0,$current_time);//creating an user object
                            $user_database = new database('localhost','root','','toaster_market');
                            $check=$user->register($user_database);
                            //echo "I got here 3";
                            switch ($check) {//registration function returning 0 if user already exists
                                case -1:
                                    header("Location: ../pages/register_page.php?id=9");//handling if user already exists
                                    break;
                                case 0:
                                header("Location: ../pages/register_page.php?id=7");//handling if email already exists
                                break;
                                case 1:
                                $_SESSION["useremail"]=NULL;
                                $_SESSION["username"]=NULL;
                                $_SESSION["password"]=NULL;
                                $_SESSION["password_confirmation"]=NULL;
                                header("Location: ../pages/login_page.php?id=3");//yay everything worked, redirect to login page
                                break;
                            }
                        }
                    }
                }
            }
        }
    }
}?>
</html>
