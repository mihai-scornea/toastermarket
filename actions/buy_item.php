<?php
namespace toaster;

include ("../classes/utilities/User.php");
include ("../classes/utilities/item.php");
include ("../classes/utilities/image.php");
include ("../classes/database/database.php");


session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/home.php");
}
$database = new database('localhost', 'root', '', 'toaster_market');
$current_time =new \DateTime();
$current_time = $current_time->format('Y-m-d H:i:s');

item::remove_unit_of_item($database,$_POST['item_id']);

$buyer=User::get_username_from_id($database, $_SESSION['user_id']);
$seller=User::get_username_from_id($database, item::get_userid_from_itemid($database, $_POST['item_id']));
$item_sold=item::get_item_from_id($database, $_POST['item_id']);
$item_name=$item_sold->item_name;
$amount_earned=$item_sold->price/10;
$price=$item_sold->price;

$prepared_query = $database->prepare("INSERT INTO transactions (date,seller,buyer,amount_paid,amount_earned_by_us,item_sold) VALUES (?,?,?,?,?,?)");
$prepared_query->bind_param("ssssss", $current_time, $seller, $buyer, $price, $amount_earned, $item_name);
$prepared_query->execute();
$prepared_query->close();

header("Location: ../pages/home.php");

?>
