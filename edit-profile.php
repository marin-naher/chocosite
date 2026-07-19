<?php
session_start();

include "classes/user.php";

$user = new User();
$id = $_SESSION["id"];
$result = $user->selectById($id);
$row = $result->fetch_assoc();

?>


<form action="" method="POST">

    <label>Full Name</label><br>
    <input type="text" name="fullname"
    value="<?php echo $row['fullname']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email"
    value="<?php echo $row['email']; ?>" required><br><br>

    <input type="submit" name="updateUser" value="Update Profile">

</form>