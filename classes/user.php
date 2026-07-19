<?php
include "database.php";

class User extends Database{

    public $conn;

    public function __construct(){
        $this->conn = $this->connect();
    }

    
    public function emailExists($email)
    {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $this->conn->query($sql);

        if($result->num_rows > 0){
            return true;
        }else{
            return false;
        }
    }

    
    public function insert($fullname,$email,$password){

        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$fullname','$email','$password')";

        return $this->conn->query($sql);
    }

    
    public function login($email,$password){

        $sql = "SELECT * FROM users
                WHERE email='$email' AND password='$password'";

        $result = $this->conn->query($sql);

        if($result->num_rows>0){
            return $result->fetch_assoc();
        }

        return false;
    }

    
    public function select(){

        $sql="SELECT * FROM users";
        return $this->conn->query($sql);
    }

    
    
    public function selectById($id){
        $sql="SELECT * FROM users WHERE id = '$id'";
        return $this->conn->query($sql);
    }

    
    public function update($id,$fullname,$email){

        $sql="UPDATE users
              SET fullname='$fullname',
                  email='$email'
              WHERE id='$id'";

        return $this->conn->query($sql);
    }


    public function delete($id){

        $sql="DELETE FROM users WHERE id='$id'";

        return $this->conn->query($sql);
    }

}