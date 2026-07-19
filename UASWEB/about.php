<?php 
require_once 'config/functions.php';
$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - About Us</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
</head>
<body>

<!-- ============================================ -->
<!-- TOP NAVBAR -->
<!-- ============================================ -->
<nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
    <div class="container text-light">
        <div class="w-100 d-flex justify-content-between">
            <div>
                <i class="fa fa-envelope mx-2"></i>
                <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:<?php echo $emailAdmin; ?>"><?php echo $emailAdmin; ?></a>
                <i class="fa fa-phone mx-2"></i>
                <a class="navbar-sm-brand text-light text-decoration-none" href="tel:<?php echo $phoneAdmin; ?>"><?php echo $phoneAdmin; ?></a>
            </div>
            <div class="d-flex align-items-center">
                <?php if(isLoggedIn()): ?>
                    <span class="text-light me-3">Welcome, <?php echo getUserName(); ?>!</span>
                    <?php if($memberLevel != 'Guest'): ?>
                        <span class="badge bg-success me-2"><?php echo $memberLevel; ?> Member</span>
                        <span class="badge bg-warning text-dark me-2"><?php echo getMemberDiscount($memberLevel); ?>% OFF</span>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="btn btn-sm btn-warning text-dark me-2"><i class="fa fa-cog"></i> Admin Panel</a>
                    <?php endif; ?>
                    <a href="profile.php" class="btn btn-sm btn-outline-light me-2">Profile</a>
                    <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-light">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light shadow">
    <div class="container">
        <a class="navbar-brand text-success logo h1" href="index.php"><?php echo $brandName; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- About Content -->
<div class="bg-success py-5">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-md-8 text-white">
                <h1>About <?php echo $brandName; ?></h1>
                <p>Christian Dior was a French fashion designer founded his eponymous fashion house in 1946. 
                    He revolutionized the world of fashion with his "New Look" silhouette in 1947, 
                    featuring cinched waists and full skirts that celebrated femininity and luxury. 
                </p>
            </div>
            <div class="col-md-4">
                <img src="assets/img/about-hero.svg" class="img-fluid" alt="About Dior">
            </div>
        </div>
    </div>
</div>

<section class="container py-5">
    <div class="row text-center pt-5 pb-3">
        <div class="col-lg-6 m-auto">
            <h1 class="h1">Our Values</h1>
            <p>The principles that guide everything we do at Dior</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-lg-3 pb-5">
            <div class="h-100 py-5 services-icon-wap shadow text-center">
                <div class="h1 text-success"><i class="fa fa-gem fa-lg"></i></div>
                <h2 class="h5 mt-4">Luxury Quality</h2>
                <p class="small">Premium materials and exceptional craftsmanship</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 pb-5">
            <div class="h-100 py-5 services-icon-wap shadow text-center">
                <div class="h1 text-success"><i class="fas fa-palette"></i></div>
                <h2 class="h5 mt-4">Timeless Design</h2>
                <p class="small">Elegant pieces that never go out of style</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 pb-5">
            <div class="h-100 py-5 services-icon-wap shadow text-center">
                <div class="h1 text-success"><i class="fa fa-leaf"></i></div>
                <h2 class="h5 mt-4">Sustainability</h2>
                <p class="small">Committed to ethical and sustainable practices</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 pb-5">
            <div class="h-100 py-5 services-icon-wap shadow text-center">
                <div class="h1 text-success"><i class="fa fa-headset"></i></div>
                <h2 class="h5 mt-4">Exclusive Service</h2>
                <p class="small">Personalized shopping experience</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark" id="tempaltemo_footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 pt-5">
                <h2 class="h2 text-success border-bottom pb-3 border-light logo"><?php echo $siteName; ?></h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><i class="fas fa-map-marker-alt fa-fw"></i> <?php echo $address; ?></li>
                    <li><i class="fa fa-phone fa-fw"></i> <a class="text-decoration-none text-light" href="tel:<?php echo $phoneAdmin; ?>"><?php echo $phoneAdmin; ?></a></li>
                    <li><i class="fa fa-envelope fa-fw"></i> <a class="text-decoration-none text-light" href="mailto:<?php echo $emailAdmin; ?>"><?php echo $emailAdmin; ?></a></li>
                </ul>
            </div>
            <div class="col-md-4 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Products</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><a class="text-decoration-none text-light" href="shop.php?category=Bags">Bags</a></li>
                    <li><a class="text-decoration-none text-light" href="shop.php?category=Shoes">Heels</a></li>
                    <li><a class="text-decoration-none text-light" href="shop.php?category=Accessories">Accessories</a></li>
                    <li><a class="text-decoration-none text-light" href="shop.php?category=Clothing">Clothing</a></li>
                </ul>
            </div>
            <div class="col-md-4 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Information</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><a class="text-decoration-none text-light" href="index.php">Home</a></li>
                    <li><a class="text-decoration-none text-light" href="about.php">About Us</a></li>
                    <li><a class="text-decoration-none text-light" href="contact.php">Contact</a></li>
                    <li><a class="text-decoration-none text-light" href="profile.php">My Account</a></li>
                </ul>
            </div>
        </div>
        <div class="row text-light mb-4">
            <div class="col-12 text-center py-3">
                <p class="text-light">Copyright &copy; 2024 <?php echo $siteName; ?> | DESTA PUTRIPRINIA </p>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>