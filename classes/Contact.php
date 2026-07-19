<?php
include "database.php";

class Contact extends Database{

    public $conn;

    public function __construct(){
        $this->conn = $this->connect();
    }

    public function insert($fullname, $email, $subject, $message)
    {
        $sql = "INSERT INTO contact(fullname,email,subject,message)
                VALUES('$fullname','$email','$subject','$message')";

        return $this->conn->query($sql);
    }

}