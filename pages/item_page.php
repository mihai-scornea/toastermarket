<?php



namespace toaster;

include ("../classes/utilities/User.php");
include ("../classes/utilities/image.php");
include ("../classes/utilities/item.php");
include ("../classes/database/database.php");


if(empty($_GET['item_id'])){
  header('Location: home.php');
  //echo 'yes';
}

$database= new database('localhost', 'root', '', 'toaster_market');

session_start();

if(!item::check_if_item_exists($database, $_GET['item_id'])){
  header('Location: home.php');
}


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

  <?php
    $item=item::get_item_from_id($database,$_GET['item_id']);
    $images=image::get_item_images($database,$_GET['item_id']);
    $image_number=count($images);
  ?>

  <table class="items_table">
      <tr class = "item_name_cell">
        <?php
          echo '<td colspan="'.$image_number.'">'.$item->item_name.'<td>';
        ?>
      </tr>
      <tr class = "list_cell">
        <?php
        foreach ($images as $image) {
          echo '<td><img src="../images/'.$image->image_id.'.'.$image->extension.'" class="gallery_image"></td>';
        }
        ?>
      </tr>
      <tr class = "item_description_cell">
        <?php
          echo '<td class = "item_description_cell" colspan="'.$image_number.'">'.$item->description.'<td>';
        ?>
      </tr>
      <tr class = "price_cell">
        <?php
          echo '<td class = "price_cell" colspan="'.$image_number.'">$ '.$item->price.'<td>';
        ?>
      </tr>
      <tr class = "stock_cell">
        <?php
          echo '<td class = "stock_cell" colspan="'.$image_number.'">Amount in stock:'.$item->amount.'<td>';
        ?>
      </tr>
      <tr class = "stock_cell">
        <?php
          if($item->amount>0){
            echo '<td class = "stock_cell" colspan="'.$image_number.'"><a class = "prev_next_button" href="buy_item.php?item_id='.$item->item_id.'">Buy now!</a><td>';
          }

        ?>
      </tr>
  </table>
<br>


<?php
if(isset($_SESSION['user_id'])){
  if($item->user_id==$_SESSION['user_id']){
    echo '<a class = "prev_next_button" href="../actions/delete_item.php?item_id='.$item->item_id.'">Delete item</a>';
  }
  if($_SESSION['is_admin']==1){
    echo '<br><br><br>
        <div>
            <a href="../actions/delete_item_admin.php?item_id='.$_GET['item_id'].'" class="delete_button">Delete this item listing as admin</a>
        </div>
        <br>
    ';
  }
}
?>

</body>
</html>
