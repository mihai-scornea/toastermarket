<?php namespace toaster;

function reArrayFiles(&$file_post) {

    $file_ary = array();
    $file_count = count($file_post['name']);
    $file_keys = array_keys($file_post);

    for ($i=0; $i<$file_count; $i++) {
        foreach ($file_keys as $key) {
            $file_ary[$i][$key] = $file_post[$key][$i];
        }
    }

    return $file_ary;
}

?>

<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
} ?>
<html>
<head>
    <title>
        Posting
    </title>
    <link rel="stylesheet" type="text/css" href="../pages/styles/RegisterLoginStyle.css">
</head>
<body>
<?php
include ("../classes/utilities/User.php");
include ("../classes/utilities/item.php");
include ("../classes/database/database.php");

//$backButton = "<br><input type=\"submit\"class=\"btn\" value=\"Back\" <a href=\"#\" onclick=\"history.back();\"></a>";


//Error checks redirecting to the login page with the corresponding error ID
// $count=count($_FILES['images']['name']);
// echo $count;
// if(!is_uploaded_file($_FILES['images']['tmp_name'][0])){
//   echo 'no files uploaded';
// }

$_SESSION["itemname"]=$_POST["itemname"];
$_SESSION["itemamount"]=$_POST["itemamount"];
$_SESSION["itemprice"]=$_POST["itemprice"];
$_SESSION["itemdescription"]=$_POST["itemdescription"];

if (empty($_POST["itemname"])) {//all errors
    header("Location: ../pages/make_post_page.php?id=1");
}
else {
    if(empty($_POST["itemamount"])){
        header("Location: ../pages/make_post_page.php?id=2");
    }
    else{
        if(empty($_POST["itemprice"])){
            header("Location: ../pages/make_post_page.php?id=3");
        }
        else{
            if(!is_uploaded_file($_FILES['images']['tmp_name'][0])){
                header("Location: ../pages/make_post_page.php?id=4");
            }
            else {
                if(count($_FILES['images']['name'])>3){
                    header("Location: ../pages/make_post_page.php?id=5");
                }
                else{
                    $_SESSION["itemname"]=NULL;
                    $_SESSION["itemamount"]=NULL;
                    $_SESSION["itemprice"]=NULL;
                    $_SESSION["itemdescription"]=NULL;

                    $database = new database('localhost','root','','toaster_market');
                    $current_time =new \DateTime();
                    $current_time = $current_time->format('Y-m-d H:i:s');
                    $item = new item(0, $_SESSION['user_id'], $_POST["itemname"], $current_time, $_POST["itemamount"], $_POST["itemprice"], $_POST["itemdescription"]);
                    $item->upload_item($database);

                    $images = reArrayFiles($_FILES['images']);


                    foreach($images as $image){
                        $info = pathinfo($image['name']);
                        $ext = $info['extension']; // get the extension of the file


                        $prepared_query = $database->prepare("INSERT INTO images (item_id, extension) VALUES (?,?)");
                        $prepared_query->bind_param("ss",$item->item_id, $ext);
                        $prepared_query->execute();
                        $prepared_query->close();
                        $image_id = $database->get_last_id();


                        $newname = $image_id.".".$ext;
                        $target = '../images/'.$newname;
                        //echo $target;
                        move_uploaded_file($image['tmp_name'],$target);
                    }
                    header("Location: ../pages/home.php");
                }
            }
        }
    }
}






?>
</body>
</html>
