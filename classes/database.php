<?php
class Database{
    public $host   ="localhost";
    public $user   ="root";
    public $pass   ="";
    public $db_name="chocotastic";


    public $conn;

    public function connect(){
        $this->conn=new mysqli($this->host,$this->user,$this->pass,$this->db_name);

        return $this->conn;
    }
}