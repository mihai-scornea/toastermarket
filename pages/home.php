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
  <?php
    if(isset($_SESSION["user_id"])){
      $database=new database('localhost', 'root', '', 'toaster_market');
      $prepared_query = $database->prepare("SELECT username FROM users WHERE user_id=?");
      $prepared_query->bind_param("s",$_SESSION["user_id"]);
      $prepared_query->bind_result($username);
      $prepared_query->execute();
      $prepared_query->fetch();
      $prepared_query->close();
      echo '
      <div class="site-title">
          Welcome, '.$username.'!
      </div><br>';

      echo "<a href='make_post_page.php' class='logout_button'>Put something up for sale</a>";
      //echo '<br>'.$database->get_last_id().'<br>';
    }
    else {
      echo '<br><br>';
    }

  ?>

  <br>
  <br>
  <form method="get" action="home.php">
      <div class="input-group">
          <input type="text" name="search">
      </div>
      <div class="input-group">
          <button type="submit" class="btn">Search</button>
      </div>
  </form>

  <br>

  <?php
  $database= new database('localhost', 'root', '', 'toaster_market');



  $search='';
  if(!empty($_GET['search'])){
    $search=$_GET['search'];
    $all_items_array = item::get_search_items($database, $search);
  }else{
    $all_items_array = item::get_all_unsold_items($database);
  }

  usort($all_items_array,function($a,$b){
      if($a->date_created<$b->date_created)
      return 1;
      else{
        if($a->date_created>$b->date_created)
          return -1;
        else{
          return 0;
        }
      }
  });


  $items_count = count($all_items_array);

  $page=1;

  if(!empty($_GET['page'])){
    if($_GET['page']>1){
      if(($_GET['page']-1)*10>$items_count){
        $_GET['page']=1;
      }
      $page = $_GET['page'];
    }
  }
  $items_array = array();

  for($i = ($page-1)*10; $i<$page*10 && $i<$items_count; $i++){
    $items_array[]=$all_items_array[$i];
  }

  ?>

  <table class="items_table">
      <tr class="items_table_title"><td colspan="6"><?php if(!empty($_GET['search'])) echo 'Results for: '.$_GET['search'].' page '.$page; else echo 'Offers page '.$page.':';?></td></tr>
      <tr class="items_table_header"><td>Picture</td><td>Name and Link</td><td>Seller</td><td>Posted on</td><td>Stock</td><td>Price</td>
      <?php foreach ($items_array as $item) {
        $images_array=image::get_item_images($database,$item->item_id);

        $seller_username=User::get_username_from_id($database, $item->user_id);
          echo '<tr><td class = "list_cell"><img src="../images/'.$images_array[0]->image_id.'.'.$images_array[0]->extension.'" class="list_image"></td>';
          echo '<td class = "list_cell"><a href="item_page.php?item_id='.$item->item_id.'">'.$item->item_name.'</td>';
          echo '<td class = "list_cell"><a href="user_page.php?user_id='.$item->user_id.'">'.$seller_username.'</td>';
          echo '<td class = "list_cell">'.date_format($item->date_created,'m-d-Y').'</td>';
          echo '<td class = "list_cell">'.$item->amount.'</td>';
          echo '<td class = "list_cell">$ '.$item->price.'</td>';
          echo '</tr>';
      }?>

      <tr class = "list_cell"><td><br>
        <?php
        if($page>1){
          echo '<a class = "prev_next_button" href="home.php?page='.($page-1).'&search='.$search.'">Prev</a>';
        }
        ?>
      </td><td colspan = "4"></td><td>
        <?php
        if($page*10<$items_count){
          echo '<a class = "prev_next_button" href="home.php?page='.($page+1).'&search='.$search.'">Next</a>';
        }
        ?>
      </td>

  </table>

</body>
</html>
