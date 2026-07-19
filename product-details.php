<?php
session_start();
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
                    <a href="contact.html">Contact us</a>
                </div>
                
            </div>
            <a href="#about">About</a>
            <a href="contact.php">Contact us</a>
        </nav>

    
        <div class="nav-right">
            <a href="cart.html" class="btn-cart">
            <i class="fa-solid fa-cart-shopping"></i> Cart
            </a>

            <?php if (isset($_SESSION["fullname"])) { ?>
                <div class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleProfileMenu(event)">
                        <i class="fa-solid fa-user"></i>
                        <i class="fa-solid fa-chevron-down" id="profile-arrow"></i>
                    </button>

                    <div class="profile-menu" id="profileMenu">
                        <a href="profile.php"><i class="fa-regular fa-circle-user"></i>My Profile</a>
                        <a href="order.php"><i class="fa-solid fa-box"></i>My Orders</a>
                        <a href="settings.php"><i class="fa-solid fa-gear"></i>Settings</a>

                        <hr>
                        <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
                    </div>
                </div>

            <?php } else { ?>

                <a href="signup.php" class="btn-signup">Sign up</a>
                <a href="login.php" class="btn-login">Log in</a>

            <?php } ?>
        </div>
    </header>


    <div class="product-container">

        <div class="product">

            <div class="product-image">

                <img src="images/dark-ctg-2.png" alt="Chocolate">

            </div>

            <div class="product-details">

                <h1>Belgian Dark Chocolate</h1>

                <div class="price">300TK</div>

                <div class="ratings">

                    <span class="star">★★★★★</span>
                    <span class="reviews">(55)</span>

                </div>

                <p class="description">

                    Experience the rich taste of premium Belgian Dark Chocolate made from the finest cocoa beans. Smooth texture, intense chocolate flavor, and a delightful sweetness make every bite unforgettable.
                    Perfect for gifts, special occasions, or simply satisfying your chocolate cravings.
                </p>

                <div class="buttons">

                    <button class="buy-btn">Buy Now</button>

                    <button class="cat-btn">Add to Cart</button>
                </div>
            </div>

            <div class="product-info">
                <h3>Product Details</h3>
                <p><strong>Category:</strong>Dark Chocolate</p>
                <p><strong>Brand:</strong>Chocotastic</p>
                <p><strong>Origin:</strong>Belgian</p>
                <p><strong>cocoa Content:</strong>70%</p>
                <p><strong>Weight:</strong>100g</p>
                <p><strong>Flavor:</strong>Rich Dark Chocolate</p>
                <p><strong>Storage:</strong>Store in a cool, dry place (15C-20C)</p>
                <p><strong>Ingredients:</strong>Cocoa Mass, Cocoa Butter,Sugar,Fresh Cream,Vanilla Extract</p>
                <p><strong>Availability:</strong>In Stock</p>
            </div>
        </div>

        <div class="similar">

            <h2>🍫 Similar Chocolates</h2>

            <div class="cards">

                <div class="card">

                    <img src="https://images.unsplash.com/photo-1511381939415-e44015466834?w=500">

                    <a href="milk-chocolate.html">Milk Chocolate</a>
                </div>

                <div class="card">

                    <img src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=500">

                    <a href="white-chocolate.html">White Chocolate</a>
                </div>

                <div class="card">

                    <img src="https://images.unsplash.com/photo-1571506165871-ee72a35bc9d4?w=500">

                    <a href="hazelnut.html">Hazelnut Chocolate</a>
                </div>

                <div class="card">

                    <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f60?w=500">

                    <a href="caramel.html">Caramel Chocolate</a>
                </div>
            </div>
        </div>
    </div>






    <footer class="footer-section">
            <div class="footer-container">
                <div class="footer-col">
                    <h3>Chocotastic</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ultricies nam dui mattis placerat fusce gravida diam fermentum. Sit sodales adipiscing rhoncus cras quam vel nam. </p>
                    <div class="social-icons">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    </div>

                </div>

                <div class="footer-col">
                    <h4>Legal Pages</h4>
                    <ul>
                        <li><a href="#">Terms and conditions</a></li>
                        <li><a href="#">Privacy</a></li>
                        <li><a href="#">Mordern Slavery Statement</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Important Links</h4>
                    <ul>
                        <li><a href="#">Get help</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Get Exclusive Deals in your Inbox</h4>
                    <form class="newsletter-form">
                        <input type="email" placeholder="youremail@gmail.com">
                        <button type="submit">Subscribe</button>
                    </form>
                    <p class="policy-text">we won't spam,read our <a href="#">email policy</a></p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>Chocotastic Copyright 2024.All Rights Reserved</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms</a>
                    <a href="#">Pricing</a>
                    <a href="#">Do not sell or share my personal information</a>
                </div>
            </div>


        </footer>



    

</body>
</html>