<?php



namespace toaster;

include ("../classes/utilities/User.php");
include ("../classes/utilities/image.php");
include ("../classes/utilities/item.php");
include ("../classes/database/database.php");
session_start();
// echo $_SESSION['user_id']; ?>
<html>
<head>
    <title>Toaster Market</title>
    <link rel="stylesheet" type="text/css" href="../styles/ToasterMarketStyle.css">
</head>
<body>
  <div class="logout_button_container">
      <?php
      $database=new database('localhost', 'root', '', 'toaster_market');
      if(!isset($_SESSION["user_id"])){
          echo "<a href='login_page.php' class='logout_button'>Log in</a>";
          echo "<a href='register_page.php' class='logout_button'>Register</a>";
      }
      else{
          echo "<a href='../actions/logout.php' class='logout_button'>Log out</a>";
      }
?>
  </div>
  <br>
  <table align = "center">
    <tr>
      <td class = "menu_cell" colspan="4">
        <img src = "ToasterMarketLogo.png" class = "toaster_logo">
      </td>
    </tr>
    <tr>
      <td class = "menu_cell">
        <a href='home.php' class= "menu_button">Home</a>
      </td>
      <td class = "menu_cell">
        <a href='users.php' class= "menu_button">Users</a>
      </td>
      <td class = "menu_cell">
        <?php
        if(isset($_SESSION['user_id'])){
          echo '<a href="user_page.php?user_id='.$_SESSION['user_id'].'" class= "menu_button">My items</a>';
        }
        else{
          echo '<a href="login_page.php" class= "menu_button">My items</a>';
        }
        ?>
      </td>
      <td class = "menu_cell">
        <a href='about.php' class= "menu_button">About us</a>
      </td>
    </tr>
  </table>
  <br>



  <table class="items_table">
      <tr class = "item_name_cell">
        <td>About us<td>
      </tr>
      <tr class = "item_description_cell">
        <td class = "item_description_cell">
        We are a little site that lets people sell stuff they don't like anymore.
        <br>
        Things besides toasters are welcome too.
        <br>
        We will take 10% of the value you sell stuff for so keep that in mind when setting a price!
        <br>
        Yes, we are greedy.
        <br>
        <br>
        Contact:
        <br>
        <br>
        Phone: +407.....
        <br>
        <br>
        Email: Toaster_Market@notarealemail.com
      </td>
      </tr>
  </table>





</body>
</html>
