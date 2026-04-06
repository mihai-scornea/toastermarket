<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/login_page.php");
} ?>


<html>
<head>
    <title>
        Buy something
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
    Buy something!
</div>
<br>
<br>
<br>
<br>
<form method="post" action="../actions/buy_item.php" enctype="multipart/form-data">
        <input type="hidden" name="item_id" value="<?= $_GET['item_id'] ?>" />
    <div class="input-group">
        <label>Card number:</label>
        <input type="text" maxlength= "16" name="card_number" value="">
    </div>
    <div class="input-group">
        <label>Card expiration date (day unimportant):</label>
        <input type="date" name="card_date" value="">
    </div>
    <div class="input-group">
        <label>CVC code:</label>
        <input type="text" maxlength= "3" name="cvc" value="">
    </div>
    <div class="input-group">
        <label>Address:</label>
        <input type="text" maxlength= "100" name="address" value="">
    </div>
    <div class="input-group">
        <button type="submit" class="btn" name="reg_user">Buy it!</button>
    </div>
</form>
</body>
</html>
