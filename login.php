<?php
session_start();

include "classes/user.php";
$user = new User();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];

    if(empty($email)||empty($password)){
        echo "<script> alert('All fields are required');</script>";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<script> alert('Invalid Email Address');</script>";
    }

    else{
       $result=$user->login($email,$password);

       if($result){
        $_SESSION["id"]=$result["id"];
        $_SESSION["fullname"]=$result["fullname"];
        $_SESSION["email"]=$result["email"];

        echo "<script> alert('Login Successful');
            window.location='index.php';
            </script>";
        }
        else{
            echo "<script> alert('Invalid Email or Password');</script>";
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
            
            <a href="signup.php" class="btn-signup">Sign Up</a>
        </div> 
    </header>


    <section>
        <div class="login-page">
            <div class="login-box">
                <div class="log-logo-area">
                    <i class="fa-solid fa-leaf"></i>
                    <h1>Chocotastic</h1>
                    <p>Taste the Best of Chocolate</p>
                </div>

                <h2>Welcome Back</h2>
                <p>Log in to continue your chocolate journey</p>

                <form action="" method="POST">

                    <div class="log-input-box">
                        <label>Email Address</label>
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>


                    <div class="log-input-box">
                        <label>Password</label>
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required minlength="6" id="password">
                        <i class="fa-solid fa-eye" id="togglePass" onclick="togglePassword('password','togglePass')"></i>
                    </div>
    
                    <div class="form-options">
                        <label><input type="checkbox" class="remember-check">Remember Me</label>
                        <a href="#">Forgot Password</a>
                    </div>
                    
                    <button type="submit">Log In</button>

                    <div class="login-area">
                        <span class="line"></span>
                        <p>or continue with</p>
                        <span class="line"></span>

                    </div>

                    <div class="social-login">
                        <a href="#" class="social-btn-google">
                            <i class="fa-brands fa-google"></i>Continue with Google</a>
                        <a href="#" class="social-btn-facebook">
                            <i class="fa-brands fa-facebook"></i>Continue with Facebook</a>
                    </div>

                    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                </form>
            </div>
        </div>
    </section>
</body>
