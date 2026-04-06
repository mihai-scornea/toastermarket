<?php

namespace toaster;

class image {
    public $image_id;
    public $item_id;
    public $extension;

    function __construct($image_id,$item_id,$extension){//constructor
      $this->image_id=$image_id;
      $this->item_id=$item_id;
      $this->extension=$extension;
        //echo 'Constr';
    }

    public static function get_item_images($database, $item_id){

        $prepared_query = $database->prepare("SELECT image_id,item_id,extension FROM images WHERE item_id = (?)");
        $prepared_query->bind_param("i",$item_id);
        $prepared_query->bind_result($entry['picture_id'],$entry['item_id'], $entry['extension']);
        $prepared_query->execute();
        //$prepared_query->fetch();


        $images_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $images_array[]=new image($entry['picture_id'],$entry['item_id'], $entry['extension']);//*oop intensifies*
        }
        $prepared_query->close();
        return $images_array;
    }

}
