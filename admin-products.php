<?php
include "classes/Product.php";

$product = new Product();
$result = $product->select();
?>
<style>
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:#fff;
}

table th{
    background:#5C2E1A;
    color:white;
    padding:8px;
    text-align:center;
}

table td{
    padding:6px 8px;
    border:1px solid #ddd;
    text-align:center;
}

table img{
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:8px;
}

 table tr:nth-child(even){
    background:#f8f8f8;
}

table tr:hover{
    background:#f5e6d3;
} 

.action-btn{
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    font-size: 14px;
    font-weight: 500;
}

.edit-btn{
    background: #28a745;
}

.edit-btn:hover{
    background: #218838;
}

.delete-btn{
    background: #dc3545;
    margin-left: 8px;
}

.delete-btn:hover{
    background: #c82333;
}
</style>

<table border ="1">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Description</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()){?>

    <tr>
        <td><?php echo $row['id'];?></td>
        <td><?php echo $row['product_name'];?></td>
        <td><?php echo $row['category'];?></td>
        <td><?php echo $row['price'];?></td>
        <td><?php echo $row['description'];?></td>
        <td>
            <img src="images/<?php echo $row['image'];?>" alt="chocolate" width="80">
        </td>
        <td>
            <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>
            |      
            <a href="delete-product.php?id=<?php echo $row['id']; ?>"
            class="action-btn delete-btn"
            onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>