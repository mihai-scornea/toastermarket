<?php

namespace toaster;

class User {
    public $user_id;
    public $email;
    public $username;
    public $password;
    public $is_admin;
    public $date_joined;

    function __construct($user_id, $email,$username, $password, $is_admin, $date_joined){//constructor
        $this->user_id=$user_id;
        $this->email=$email;
        $this->username=$username;
        $this->password=$password;
        $this->is_admin=$is_admin;
        $this->date_joined=$date_joined;

        //echo 'Constr';
    }


    public function register($database){//this function first checks if an user already is in the database then if they are not, it registers them. Returns 1 if successful.
        //returns -1 if the email is duplicate
        //$check_duplicate_username=$database->query("SELECT username FROM users WHERE username='$this->username'");
        //$check_duplicate_email=$database->query("SELECT email FROM users WHERE email='$this->email'");

        $prepared_query = $database->prepare("SELECT username FROM users WHERE username=?");
        $prepared_query->bind_param("s",$this->username);
        $prepared_query->bind_result($check_duplicate_username);
        $prepared_query->execute();
        $prepared_query->fetch();
        $prepared_query->close();

        $prepared_query = $database->prepare("SELECT email FROM users WHERE email=?");
        $prepared_query->bind_param("s",$this->email);
        $prepared_query->bind_result($check_duplicate_email);
        $prepared_query->execute();
        $prepared_query->fetch();
        $prepared_query->close();

        if(empty($check_duplicate_email)){
            if(empty($check_duplicate_username)){
                $hashed_password=password_hash($this->password,PASSWORD_DEFAULT);//storing password in database as hash
                $prepared_query = $database->prepare("INSERT INTO users (email, username, password, is_admin, date_joined) VALUES (?,?,?,?,?)");
                $prepared_query->bind_param("sssss",$this->email,$this->username,$hashed_password, $this->is_admin, $this->date_joined);
                $prepared_query->execute();
                $prepared_query->close();

                //mysqli_query($database->get_db(),$register_query);
                return 1;
            }
            else
                return 0;
        }
        else
            return -1;
    }

    public function login($database){//checks if password matches hash from database and returns 1 if successful
        $prepared_query = $database->prepare("SELECT password FROM users WHERE username = ?");
        $prepared_query->bind_param("s",$this->username);
        $prepared_query->bind_result($find_password);
        $prepared_query->execute();
        $prepared_query->fetch();
        $prepared_query->close();
        //$find_password=$database->query("SELECT password FROM users WHERE username='$this->username'");
        if(empty($find_password)){
            return 0;
        }
        else{
            if(password_verify($this->password,$find_password)){
                return 1;
            }
            else{
                return 0;
            }
        }
    }

    public function get_username(){
        return $this->username;
    }

    public static function get_username_from_id($database, $user_id){
        $prepared_query = $database->prepare("SELECT username FROM users WHERE user_id = ?");
        $prepared_query->bind_param("s",$user_id);
        $prepared_query->bind_result($username);
        $prepared_query->execute();
        $prepared_query->fetch();
        $prepared_query->close();
        return $username;
    }


    public static function get_all_users($database){

        $prepared_query = $database->prepare("SELECT user_id,username,date_joined FROM users");
        $prepared_query->bind_result($entry['user_id'],$entry['username'],$entry['date_joined']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $users_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_joined']);
            $users_array[]=new User($entry['user_id'],'', $entry['username'], '', 0, $created_on);//*oop intensifies*
        }
        $prepared_query->close();
        return $users_array;
    }

    public static function get_search_users($database, $search){
        $search='%'.$search.'%';
        $prepared_query = $database->prepare("SELECT user_id,username,date_joined FROM users WHERE username LIKE ?");
        $prepared_query->bind_param("s", $search);
        $prepared_query->bind_result($entry['user_id'],$entry['username'],$entry['date_joined']);
        $prepared_query->execute();
        //$prepared_query->fetch();

        $users_array = array();
        while($prepared_query->fetch()/*$entry=mysqli_fetch_object($tasks)*/){
            $created_on= new \DateTime($entry['date_joined']);
            $users_array[]=new User($entry['user_id'],'', $entry['username'], '', 0, $created_on);//*oop intensifies*
        }
        $prepared_query->close();
        return $users_array;
    }

    public static function check_if_user_exists($database, $user_id){
      $prepared_query = $database->prepare("SELECT user_id FROM users WHERE user_id = ?");
      $prepared_query->bind_param("s", $user_id);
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

}
