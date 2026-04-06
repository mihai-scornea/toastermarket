<?php
namespace toaster;

class database {
    public static $link='localhost';
    public static $user='root';
    public static $password='';
    public static $database_name='toaster_market';
    private $db;

    function __construct($link,$user,$password,$database_name){
        $this->db=mysqli_connect($link, $user, $password, $database_name);
        //echo 'Constr';
    }


    public function get_db(){
        return $this->db;
    }

    public function link($link,$user,$password,$table){
        $this->db=mysqli_connect($link,$user,$password,$table);
    }

    public function query($query){
        return $this->db->query($query);
    }

    public function prepare($query){
        return $this->db->prepare($query);
    }

    public function close(){
        return $this->db->close();
    }

    public function get_last_id(){
      return $this->db->insert_id;
    }
}





?>
