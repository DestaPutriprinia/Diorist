<?php
require_once 'config/functions.php';
require_once 'config/Database.php';
require_once 'classes/Product.php';

// AMBIL DATA PRODUK DARI DATABASE
$db = Database::getInstance()->getConnection();
$productObj = new Product($db);
$stmt = $productObj->read();
$allProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// AMBIL 3 PRODUK UNTUK FEATURED
$featuredProducts = array_slice($allProducts, 0, 3);

// AMBIL MEMBER LEVEL UNTUK DISKON
$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - Official Store</title>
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

<!-- ============================================ -->
<!-- MAIN NAVBAR -->
<!-- ============================================ -->
<nav class="navbar navbar-expand-lg navbar-light shadow">
    <div class="container">
        <a class="navbar-brand text-success logo h1" href="index.php"><?php echo $brandName; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ============================================ -->
<!-- HERO BANNER -->
<!-- ============================================ -->
<div class="bg-success py-5 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="display-4"><?php echo $tagline; ?></h1>
                <p class="lead">Discover the finest collection of Dior luxury pieces.</p>
                <a href="shop.php" class="btn btn-light btn-lg text-success">Shop Now</a>
            </div>
            <div class="col-md-5">
                <img src="assets/img/banner_img_01.png" class="img-fluid rounded" alt="Dior">
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- CATEGORIES SECTION -->
<!-- ============================================ -->
<section class="container py-5">
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <h1 class="h1">Featured Collection</h1>
            <p>The finest selection from Dior's collection for you</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-4 p-5 mt-3 text-center">
            <img src="assets/img/category_img_01.jpg" class="rounded-circle img-fluid border w-75" alt="Bags">
            <h5 class="text-center mt-3 mb-3">Bags</h5>
            <a href="shop.php?category=Bags" class="btn btn-success">Shop Now</a>
        </div>
        <div class="col-12 col-md-4 p-5 mt-3 text-center">
            <img src="assets/img/category_img_02.jpg" class="rounded-circle img-fluid border w-75" alt="Heels">
            <h5 class="text-center mt-3 mb-3">Heels</h5>
            <a href="shop.php?category=Shoes" class="btn btn-success">Shop Now</a>
        </div>
        <div class="col-12 col-md-4 p-5 mt-3 text-center">
            <img src="assets/img/category_img_03.jpg" class="rounded-circle img-fluid border w-75" alt="Accessories">
            <h5 class="text-center mt-3 mb-3">Accessories</h5>
            <a href="shop.php?category=Accessories" class="btn btn-success">Shop Now</a>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- FEATURED PRODUCTS -->
<!-- ============================================ -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row text-center py-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Featured Collection</h1>
                <p>Discover our most sought-after Dior pieces</p>
            </div>
        </div>
        <div class="row">
            <?php if (count($featuredProducts) > 0): ?>
                <?php foreach ($featuredProducts as $product): 
                    $displayPrice = $product['price'];
                    $isDiscounted = false;
                    if(isLoggedIn() && $memberLevel != 'Guest') {
                        require_once 'classes/DiscountFactory.php';
                        $discountStrategy = DiscountFactory::getDiscountStrategy($memberLevel);
                        $displayPrice = $discountStrategy->applyDiscount($product['price']);
                        $isDiscounted = ($displayPrice < $product['price']);
                    }
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>" style="height: 250px; object-fit: cover;">
                        </a>
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($product['category']); ?></span>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="h5 text-decoration-none text-dark d-block">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    <?php if($isDiscounted): ?>
                                        <del class="text-muted small"><?php echo formatRupiah($product['price']); ?></del>
                                        <span class="h5 text-success d-block"><?php echo formatRupiah($displayPrice); ?></span>
                                        <span class="badge bg-danger">Member</span>
                                    <?php else: ?>
                                        <span class="h5 text-success"><?php echo formatRupiah($product['price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-success">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No products available.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="shop.php" class="btn btn-success btn-lg">
                <i class="fa fa-arrow-right"></i> View All Products
            </a>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- FOOTER -->
<!-- ============================================ -->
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
                <p class="text-light">Copyright &copy; 2024 <?php echo $siteName; ?> | DESTA PUTRIPRINIA</p>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/templatemo.js"></script>
</body>
</html>