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

  <div class="site-title">
      Find an user
  </div><br>
  <?php
    if(isset($_SESSION["user_id"])){

      echo "<a href='make_post_page.php' class='logout_button'>Put something up for sale</a>";
      //echo '<br>'.$database->get_last_id().'<br>';
    }
    else {
      echo '<br><br>';
    }

  ?>

  <br>
  <br>
  <form method="get" action="users.php">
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
    $all_users_array = User::get_search_users($database, $search);
  }else{
    $all_users_array = User::get_all_users($database);
  }

  usort($all_users_array,function($a,$b){
      if($a->username<$b->username)
      return -1;
      else{
        if($a->username>$b->username)
          return 1;
        else{
          return 0;
        }
      }
  });


  $users_count = count($all_users_array);

  $page=1;

  if(!empty($_GET['page'])){
    if($_GET['page']>1){
      if(($_GET['page']-1)*10>$users_count){
        $_GET['page']=1;
      }
      $page = $_GET['page'];
    }
  }
  $users_array = array();

  for($i = ($page-1)*10; $i<$page*10 && $i<$users_count; $i++){
    $users_array[]=$all_users_array[$i];
  }

  ?>

  <table class="items_table">
      <tr class="items_table_title"><td colspan="2"><?php if(!empty($_GET['search'])) echo 'Results for: '.$_GET['search'].' page '.$page; else echo 'Offers page '.$page.':';?></td></tr>
      <tr class="items_table_header"><td>Username and Link</td><td>Joined on</td>
      <?php foreach ($users_array as $user) {
          echo '<tr>';
          echo '<td class = "list_cell"><a href="user_page.php?user_id='.$user->user_id.'">'.$user->username.'</a></td>';
          echo '<td class = "list_cell"> '.date_format($user->date_joined,'m-d-Y').'</td>';
          echo '</tr>';
      }?>

      <tr class = "list_cell"><td><br>
        <?php
        if($page>1){
          echo '<a class = "prev_next_button" href="users.php?page='.($page-1).'&search='.$search.'">Prev</a>';
        }
        ?>
      </td><td colspan = "4"></td><td>
        <?php
        if($page*10<$users_count){
          echo '<a class = "prev_next_button" href="users.php?page='.($page+1).'&search='.$search.'">Next</a>';
        }
        ?>
      </td>

  </table>

</body>
</html>
