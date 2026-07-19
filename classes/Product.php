<?php
include "database.php";

class Product extends Database{

    public $conn;

    public function __construct(){
        $this->conn = $this->connect();
    }

    public function insert($product_name, $category, $price, $description,$image)
    {
        $sql = "INSERT INTO products(product_name,category,price, description,image)
                VALUES('$product_name', '$category', '$price', '$description','$image')";

        return $this->conn->query($sql);
    }

    public function select(){

        $sql="SELECT * FROM products";
        return $this->conn->query($sql);
    }

    public function selectByCategory($category){
        $sql="SELECT * FROM products WHERE category = '$category'";
        return $this->conn->query($sql);
    }


    public function selectById($id){
        $sql="SELECT * FROM products WHERE id = '$id'";
        return $this->conn->query($sql);
    }
  


    public function update($id, $product_name, $category, $price, $description,$image){
        
        $sql = "UPDATE products SET 
        product_name = '$product_name',
        category = '$category',
        price = '$price',
        description = '$description',
        image = '$image'
        WHERE id = '$id' ";

        return $this->conn->query($sql);
    }


    public function delete($id){
        $sql="DELETE FROM products WHERE id = '$id'";
        return $this->conn->query($sql);
    }
    


}
