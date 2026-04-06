<?php

namespace toaster;

include ("../classes/utilities/User.php");
include ("../classes/utilities/item.php");
include ("../classes/utilities/image.php");
include ("../classes/database/database.php");

class deletors {
    public static function delete_images_of_item($database, $item_id){
      $prepared_query = $database->prepare("SELECT image_id,item_id, extension FROM images WHERE item_id =?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->bind_result($entry['image_id'],$entry['item_id'],$entry['extension']);
      $prepared_query->execute();

      $images_array = array();
      while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
          $images_array[]=new image($entry['image_id'], $entry['item_id'], $entry['extension']);//*oop intensifies*
      }
      $prepared_query->close();

      $prepared_query = $database->prepare("DELETE FROM images WHERE item_id =?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->execute();
      $prepared_query->close();

      foreach ($images_array as $image) {
        $image_name='../images/'.$image->image_id.'.'.$image->extension;
        echo $image_name.'<br><br>';

        if(\unlink($image_name)){
          echo'success<br><br>';
        }else{
          echo'nope<br><br>';
        }
      }
    }

    public static function delete_item($database, $item_id){
      deletors::delete_images_of_item($database, $item_id);

      $prepared_query = $database->prepare("DELETE FROM items WHERE item_id =?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->execute();
      $prepared_query->close();
    }




    public static function delete_user($database, $user_id){
      $items=array();
      $items=item::get_all_user_items($database, $user_id);

      foreach ($items as $item) {
        deletors::delete_item($database, $item->item_id);
      }

      $prepared_query = $database->prepare("DELETE FROM users WHERE user_id =?");
      $prepared_query->bind_param("s", $user_id);
      $prepared_query->execute();
      $prepared_query->close();
    }

}
?>
