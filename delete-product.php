<?php
include "classes/Product.php";

$product = new Product();

$id = $_GET['id'];

$result = $product->delete($id);

if($result){
    header("Location:admin-products.php");
    exit();
}
else{
    echo "Product Delete Failed";
}

?>