<?php

namespace toaster;

class item {
    public $item_id;
    public $user_id;
    public $item_name;
    public $date_created;
    public $amount;
    public $price;
    public $description;

    function __construct($item_id,$user_id, $item_name, $date_created, $amount, $price, $description){//constructor
        $this->item_id=$item_id;
        $this->user_id=$user_id;
        $this->item_name=$item_name;
        $this->date_created=$date_created;
        $this->amount=$amount;
        $this->price=$price;
        $this->description=$description;
        //echo 'Constr';
    }


    public function upload_item($database){

        $database = new database('localhost','root','','toaster_market');
        $prepared_query = $database->prepare("INSERT INTO items (user_id, item_name, date_created, amount, price, description) VALUES (?,?,?,?,?,?)");
        $prepared_query->bind_param("ssssss",$this->user_id,$this->item_name,$this->date_created, $this->amount, $this->price, $this->description);
        $prepared_query->execute();
        $prepared_query->close();
        $this->item_id = $database->get_last_id();
            return $this->item_id;
    }

    public static function get_all_unsold_items($database){

        $prepared_query = $database->prepare("SELECT item_id,user_id,item_name,date_created, amount, price, description FROM items WHERE amount > 0");
        $prepared_query->bind_result($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $items_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_created']);
            $items_array[]=new item($entry['item_id'], $entry['user_id'], $entry['item_name'], $created_on, $entry['amount'], $entry['price'], $entry['description']);//*oop intensifies*
        }
        $prepared_query->close();
        return $items_array;
    }

    public static function get_search_items($database, $search){
        $search='%'.$search.'%';
        $prepared_query = $database->prepare("SELECT item_id,user_id,item_name,date_created, amount, price, description FROM items WHERE item_name LIKE ? OR description LIKE ?");
        $prepared_query->bind_param("ss", $search, $search);
        $prepared_query->bind_result($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $items_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_created']);
            $items_array[]=new item($entry['item_id'], $entry['user_id'], $entry['item_name'], $created_on, $entry['amount'], $entry['price'], $entry['description']);//*oop intensifies*
        }
        $prepared_query->close();
        return $items_array;
    }

    public static function get_userid_from_itemid($database, $item_id){
        $prepared_query = $database->prepare("SELECT user_id FROM items WHERE item_id = ?");
        $prepared_query->bind_param("s",$item_id);
        $prepared_query->bind_result($user_id);
        $prepared_query->execute();
        $prepared_query->fetch();
        $prepared_query->close();
        return $user_id;
    }

    public static function get_all_user_items($database, $user_id){

        $prepared_query = $database->prepare("SELECT item_id,user_id,item_name,date_created, amount, price, description FROM items WHERE user_id = ?");
        $prepared_query->bind_param("s",$user_id);
        $prepared_query->bind_result($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $items_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_created']);
            $items_array[]=new item($entry['item_id'], $entry['user_id'], $entry['item_name'], $created_on, $entry['amount'], $entry['price'], $entry['description']);//*oop intensifies*
        }
        $prepared_query->close();
        return $items_array;
    }

    public static function get_user_search_items($database, $search, $user_id){
        $search='%'.$search.'%';
        $prepared_query = $database->prepare("SELECT item_id,user_id,item_name,date_created, amount, price, description FROM items WHERE (item_name LIKE ? OR description LIKE ?) AND user_id=?");
        $prepared_query->bind_param("sss", $search, $search, $user_id);
        $prepared_query->bind_result($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $items_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_created']);
            $items_array[]=new item($entry['item_id'], $entry['user_id'], $entry['item_name'], $created_on, $entry['amount'], $entry['price'], $entry['description']);//*oop intensifies*
        }
        $prepared_query->close();
        return $items_array;
    }

    public static function get_item_from_id($database, $item_id){
      $prepared_query = $database->prepare("SELECT item_id,user_id,item_name,date_created, amount, price, description FROM items WHERE item_id = ?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->bind_result($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
      $prepared_query->execute();
      $prepared_query->fetch();
      $prepared_query->close();

      $item = new item($entry['item_id'],$entry['user_id'],$entry['item_name'],$entry['date_created'], $entry['amount'], $entry['price'], $entry['description']);
      return $item;
    }


    public static function check_if_item_exists($database, $item_id){
      $prepared_query = $database->prepare("SELECT item_id FROM items WHERE item_id = ?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->bind_result($entry);
      $prepared_query->execute();
      $prepared_query->fetch();
      $prepared_query->close();

      if($entry){
        return 1;
      }
      else{
        return 0;
      }
    }

    public static function check_if_user_has_item($database, $item_id, $user_id){
      $prepared_query = $database->prepare("SELECT item_id FROM items WHERE item_id = ? AND user_id= ?");
      $prepared_query->bind_param("ss", $item_id, $user_id);
      $prepared_query->bind_result($entry);
      $prepared_query->execute();
      $prepared_query->fetch();
      $prepared_query->close();

      if($entry){
        return 1;
      }
      else{
        return 0;
      }
    }

    public static function remove_unit_of_item($database, $item_id){
      $prepared_query = $database->prepare("UPDATE items SET amount = amount-1 WHERE item_id = ?");
      $prepared_query->bind_param("s", $item_id);
      $prepared_query->execute();
      $prepared_query->close();
    }


}
