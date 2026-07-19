<?php
session_start();

include "classes/user.php";
$user = new User();


if($_SERVER["REQUEST_METHOD"]=="POST"){
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    if(empty($fullname)||empty($email)||empty($password)||empty($confirmPassword)){
        echo "<script> alert('All fields are required');</script>";
    }

    elseif(!preg_match("/^[A-Za-z.\-\s]+$/",$fullname)){
        echo "<script> alert('Only alphabet is allow');</script>";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<script> alert('Invalid Email Address');</script>";
    }

    elseif(strlen($password)<6){
        echo "<script> alert('password will be minimum 6 characters');</script>";
    }
    elseif($password!=$confirmPassword){
        echo "<script> alert('password dose not match');</script>";
    }

    elseif(!isset($_POST["terms"])){
        echo "<script> alert('Please accept Terms & Conditions');</script>";
    }

    else{
        if($user->emailExists($email)){
            echo "<script> alert('Email already exists');</script>";

        }
        else{
            if($user->insert($fullname,$email,$password)){

            $_SESSION["fullname"]=$fullname;
            $_SESSION["email"]=$email;
            
                echo "<script> alert('Signup Successful');
                window.location='index.php'; </script>";
            }
            else{
            echo "<script> alert('Signup Failed');</script>";
        }
    }
    }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chocotestic</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Imbue:opsz,wght@8..144,400;8..144,700&family=Poppins:wght@300;400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="script.js" defer></script>
</head>
<body>
    
    <!--navbar section start-->
   <header>
        <div class="logo">
            <a href="index.php">Chocotastic</a>
        </div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <div class="dropdown">
                <a href="javascript:void(0)" class="dropbtn" onclick="toggleMenu()">Shop <i class="fa-solid fa-chevron-down" id="arrow"></i></a>
                <div class="dropdown-content" id="myDropdown">
                    <a href="index.php">Home</a>
                    <div class="dropdown-sub">
                        <a href="javascript:void(0)" class="sub-btn" onclick="toggleSubMenu(event)">Category <i class="fa-solid fa-chevron-right" id="sub-arrow"></i></a>
                        <div class="dropdown-sub-content" id="subDropdown">
                            <a href="#white">White Chocolate</a>
                            <a href="#milk">Milk Chocolate</a>
                            <a href="#semi-dark">Semi Dark Chocolate</a>
                            <a href="#dark">Dark Chocolate</a>
                            <a href="#gift">Gifts Item</a>
                        </div>
                    </div>
                    <a href="bestsell.html">Best Seller</a>
                    <a href="new-chocolate.html">New Chocolate</a>
                    <a href="special-offer.html">Special Offer</a>
                    <a href="ternding-item.html">Trending Chocolate</a>
                    <a href="#about">About us</a>
                    <a href="contact.php">Contact us</a>
                </div>
                
            </div>
            <a href="#about">About</a>
            <a href="contact.php">Contact us</a>
        </nav>

    
        <div class="nav-right">
            <a href="cart.html" class="btn-cart">
                <i class="fa-solid fa-cart-shopping"></i>Cart</a>
            
            <a href="login.php" class="btn-login">Log In</a>
        </div> 
    </header>


    <section>
        <div class="signup-page">
            <div class="signup-box">
                <div class="logo-area">
                    <i class="fa-solid fa-leaf"></i>
                    <h1>Chocotastic</h1>
                    <p>Taste the Best of Chocolate</p>
                </div>

                <h2>Create Account</h2>
                <p>Join us & enjoy our delicious chocolates</p>

                <form action="" method="POST">

                    <div class="input-box">
                        <label>Full Name</label>
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
                    </div>

                    <div class="input-box">
                        <label>Email Address</label>
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>


                    <div class="input-box">
                        <label>Password</label>
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Create a password" required minlength="6">
                        <i class="fa-solid fa-eye" id="togglePass" onclick="togglePassword('password','togglePass')"></i>
                    </div>


                    <div class="input-box">
                        <label>Confirm Password</label>
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required minlength="6">
                        <i class="fa-solid fa-eye" id="toggleConfirm" onclick="togglePassword('confirmPassword','toggleConfirm')"></i>
                    </div>

                    <label><input type="checkbox" class="terms-check" name="terms">I agree to Terms & conditions</label>
                    <button type="submit">Sign Up</button>

                    <div class="signup-area">
                        <span class="line"></span>
                        <p>or continue with</p>
                        <span class="line"></span>

                    </div>

                    <div class="social-signup">
                        <a href="#" class="social-btn-google">
                            <i class="fa-brands fa-google"></i>Continue with Google</a>
                        <a href="#" class="social-btn-facebook">
                            <i class="fa-brands fa-facebook"></i>Continue with Facebook</a>
                    </div>

                    <p>Already have an account? <a href="login.php">Login</a></p>
                </form>
            </div>
        </div>
    </section>
</body>