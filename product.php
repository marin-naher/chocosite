<?php
include "classes/Product.php";

$product = new Product();

if(isset($_POST["addProduct"])){

    $product_name = $_POST["product_name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $description = $_POST["description"];
    $image = $_FILES["image"]["name"];

    move_uploaded_file($_FILES["image"]["tmp_name"], "images/".$image);

    if($product->insert($product_name, $category, $price, $description, $image)){
        echo "<script>alert('Product Added Successfully');</script>";
    }else{
        echo "<script>alert('Failed to Add Product');</script>";
    }

}
?>

<style>
    form { width: 400px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; }
    label { font-weight: bold; }
    input, select, textarea, button { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
    button { background: #8B4513; color: white; cursor: pointer; border: none; transition:.3s}
    button:hover { background: #5C3317; transform:scale(1.05)}
</style>

<form action="" method="POST" enctype="multipart/form-data">

    <label>Product Name</label><br>
    <input type="text" name="product_name" required><br><br>

    <label>Category</label><br>
    <select name="category" required >
        <option value=""disabled selected>Select Category</option>
        <option value="White Chocolate">White Chocolate</option>
        <option value="Milk Chocolate">Milk Chocolate</option>
        <option value="Semi Dark Chocolate">Semi Dark Chocolate</option>
        <option value="Dark Chocolate">Dark Chocolate</option>
        <option value="Gift Item">Gift Item</option>
        <option value="Semi Dark Chocolate">Best Sell Chocolate</option>
        <option value="Dark Chocolate">New Chocolate</option>
        <option value="Gift Item">Trending Chocolate</option>
        <option value="Semi Dark Chocolate">Special Offer Chocolate</option>
    </select><br><br>

    <label>Price</label><br>
    <input type="number" name="price" step="0.01" required><br><br>

    <label>Description</label><br>
    <textarea name="description" rows="5" required></textarea><br><br>

    <label>Product Image</label><br>
    <input type="file" name="image" required><br><br>

    <button type="submit" name="addProduct">Add Product</button>

</form>