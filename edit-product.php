<?php
include "classes/Product.php";

$product = new Product();

$id = $_GET['id'];
$result = $product->selectById($id);
$row = $result->fetch_assoc();

if(isset($_POST['updateProduct'])){

    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];

    if($image != ""){
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);
    }else{
        $image = $row['image'];
    }

    if($product->update($id, $product_name, $category, $price, $description, $image)){

        header("Location: admin-products.php");
        exit();

    }else{
        echo "<script>alert('Update Failed');</script>";
    }

}
?>

 <style>
        body{
            background:#fff;
            font-family:Arial, sans-serif;
        }

        .edit-container{
            width:500px;
            margin:40px auto;
            background:#f9f9f9;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .edit-container h2{
            text-align:center;
            color:#5C2E1A;
        }

        .edit-container input,
        .edit-container select,
        .edit-container textarea{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            box-sizing:border-box;
        }

        .update-btn{
            background:#5C2E1A;
            color:white;
            border:none;
            padding:12px;
            cursor:pointer;
            transition:.3s:
        }

        .update-btn:hover{
            background:#7B3F24;
            transform:scale(1.05);
        }
    </style>


<div class="edit-container">
    <h2>Edit Product</h2>
    
    <form action="" method="POST" enctype="multipart/form-data">

    <label>Product Name</label><br>
    <input type="text" name="product_name"
    value="<?php echo $row['product_name']; ?>" required><br><br>

    <label>Category</label><br>
    <select name="category" required>

        <option value="White Chocolate"
        <?php if($row['category']=="White Chocolate") echo "selected"; ?>>
        White Chocolate</option>

        <option value="Milk Chocolate"
        <?php if($row['category']=="Milk Chocolate") echo "selected"; ?>>
        Milk Chocolate</option>

        <option value="Semi Dark Chocolate"
        <?php if($row['category']=="Semi Dark Chocolate") echo "selected"; ?>>
        Semi Dark Chocolate</option>

        <option value="Dark Chocolate"
        <?php if($row['category']=="Dark Chocolate") echo "selected"; ?>>
        Dark Chocolate</option>

        <option value="Best Sell Chocolate"
        <?php if($row['category']=="Best Sell Chocolate") echo "selected"; ?>>
        Best Sell Chocolate</option>

        <option value="New Chocolate Item"
        <?php if($row['category']=="New Chocolate Item") echo "selected"; ?>>
        New Chocolate Item</option>

        <option value="Trending Chocolate"
        <?php if($row['category']=="Trending Chocolate") echo "selected"; ?>>
        Trending Chocolate</option>

        <option value="Special Offer Chocolate"
        <?php if($row['category']=="Special Offer Chocolate") echo "selected"; ?>>
        Special Offer Chocolate</option>

        <option value="Gift Item"
        <?php if($row['category']=="Gift Item") echo "selected"; ?>>
        Gift Item </option>

    </select><br><br>

    <label>Price</label><br>
    <input type="number" name="price"
    value="<?php echo $row['price']; ?>" required><br><br>

    <label>Description</label><br>
    <textarea name="description" rows="5" cols="40"><?php echo $row['description']; ?></textarea><br><br>

    <label>Current Image</label><br>
    <img src="images/<?php echo $row['image']; ?>" width="120"><br><br>

    <label>Change Image</label><br>
    <input type="file" name="image"><br><br>

    <input type="submit" name="updateProduct" value="Update Product" class="update-btn">

</form>
</div>
