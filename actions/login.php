<?php namespace toaster; ?>

<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
} ?>
<html>
<head>
    <title>
        Logging in
    </title>
    <link rel="stylesheet" type="text/css" href="../pages/styles/RegisterLoginStyle.css">
</head>
<body>
<?php
include ("../classes/utilities/User.php");
include ("../classes/database/database.php");

//$backButton = "<br><input type=\"submit\"class=\"btn\" value=\"Back\" <a href=\"#\" onclick=\"history.back();\"></a>";

$_SESSION["username"]=$_POST["username"];
$_SESSION["password"]=$_POST["password"];
//Error checks redirecting to the login page with the corresponding error ID
if (empty($_POST["username"])) {//no username entered
    header("Location: ../pages/login_page.php?id=1");
} else {

    if (empty($_POST["password"])) {//no password entered
        header("Location: ../pages/login_page.php?id=2");
    } else {

        $current_time =new \DateTime();
        $current_time = $current_time->format('Y-m-d H:i:s');
        $user = new User(0, '', strtolower($_POST["username"]), $_POST["password"],0,$current_time);
        $user_database = new database('localhost', 'root', '', 'toaster_market');
        if ($user->login($user_database) == 1) {

            $username=$user->get_username();//Sets the session id to the username if login check is successful
            $prepared_query = $user_database->prepare("SELECT user_id, is_admin FROM users WHERE username = ?");
            $prepared_query->bind_param("s",$username);
            $prepared_query->bind_result($_SESSION['user_id'],$_SESSION['is_admin']);
            $prepared_query->execute();
            $prepared_query->fetch();
            $prepared_query->close();
            //$_SESSION['user_id_number']=$user_database->query("SELECT id FROM users WHERE username = '$username'")->fetch_assoc()['id'];
            echo "Login successful! Redirecting!";

            $_SESSION["username"]=NULL;
            $_SESSION["password"]=NULL;

            //echo $_SESSION['user_id'];
            header("Location: ../pages/home.php");//redirects to the main attraction
        } else {
            header("Location: ../pages/login_page.php?id=4");//invalid user or password
        }
    }
}
?>
</body>
</html>
