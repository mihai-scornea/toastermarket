<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
} ?>


<html>
<head>
    <title>
        Sell something
    </title>
    <link rel="stylesheet" type="text/css" href="../styles/RegisterLoginStyle.css">
</head>
<body>
<br>
<div class="back_button_container">
    <a href="home.php" class="back_button">Back to main page</a>
</div>
<br>
<br>
<div class="site-title">
    Sell something!
</div>
<br>
<br>
<br>
<br>
<form method="post" action="../actions/make_post.php" enctype="multipart/form-data">
    <div class="input-group">
        <label>Item name:</label>
        <input type="text" maxlength= "50" name="itemname" value="<?php if(isset($_SESSION["itemname"])){echo $_SESSION["itemname"];}?>">
    </div>
    <div class="input-group">
        <label>Amount:</label>
        <input type="number" step="1" min=1 name="itemamount" value="<?php if(isset($_SESSION["itemamount"])){echo $_SESSION["itemamount"];}?>">
    </div>
    <div class="input-group">
        <label>Price:</label>
        <input type="number" step="0.01" min=0 name="itemprice" value="<?php if(isset($_SESSION["itemprice"])){echo $_SESSION["itemprice"];}?>">
    </div>
    <label>Up to 3 photos of your item:</label>
    <input name="images[]" type="file" multiple="multiple" accept="image/png, image/jpeg" />
    <div class="input-group">
        <label>Item description:</label>
        <textarea rows = "20" width = "400px" class = "description_box" maxlength= "1000" name="itemdescription"><?php if(isset($_SESSION["itemdescription"])){echo $_SESSION["itemdescription"];}?></textarea>
    </div>
    <div class="input-group">
        <button type="submit" class="btn" name="reg_user">Put up for sale!</button>
    </div>
</form>
<?php
if(isset($_GET['id'])){
    switch ($_GET['id']){//The mighty switch of error messages, register.php can redirect to this page, also sending an ID through GET
        case 1:
            echo '<div class="failure">Please enter an item name!</div>';
          break;
        case 2:
            echo '<div class="failure">Please enter an amount!</div>';
        break;
        case 3:
            echo '<div class="failure">Please enter a price!</div>';
        break;
        case 4:
            echo '<div class="failure">Please upload at least a file!</div>';
        break;
        case 5:
            echo '<div class="failure">You can\'t upload more than 3 files!</div>';
        break;
    }
}

$_SESSION["itemname"]=NULL;
$_SESSION["itemamount"]=NULL;
$_SESSION["itemprice"]=NULL;
$_SESSION["itemdescription"]=NULL;
?>
</body>
</html>
