<?php
require_once 'config/functions.php';
require_once 'config/Database.php';
require_once 'classes/Product.php';
require_once 'classes/DiscountFactory.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$db = Database::getInstance()->getConnection();
$productObj = new Product($db);
$product = $productObj->readById($productId);

if (!$product) {
    header('Location: shop.php');
    exit;
}

//  MATERI COOKIE
tambahRecentlyViewed($product['id']);


$recentlyViewedIds = getRecentlyViewedIds($product['id']);
$recentlyViewedProducts = [];
if (!empty($recentlyViewedIds)) {
    foreach ($recentlyViewedIds as $rvId) {
        $rvProduct = $productObj->readById($rvId);
        if ($rvProduct) {
            $recentlyViewedProducts[] = $rvProduct;
        }
    }
}

// --- FACTORY PATTERN: Discount Calculation ---
$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';
$originalPrice = $product['price'];

// Gunakan Factory Pattern untuk mendapatkan strategi diskon
$discountStrategy = DiscountFactory::getDiscountStrategy($memberLevel);
$discountedPrice = $discountStrategy->applyDiscount($originalPrice);
$isDiscounted = ($discountedPrice != $originalPrice);
$discountPercent = getMemberDiscount($memberLevel);
?>
<!-- (HTML dan navbar di bawahnya tetap sama seperti template Anda) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - <?php echo htmlspecialchars($product['name']); ?></title>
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
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Product Detail -->
<section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="<?php echo $product['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <span class="badge bg-success mb-2"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h1 class="h2"><?php echo htmlspecialchars($product['name']); ?></h1>
                            <?php tampilkanRating($product['rating']); ?>
                            
                            <!-- Price with Factory Pattern Discount -->
                            <?php if($isDiscounted): ?>
                                <p class="h3 py-2">
                                    <span class="text-danger"><del><?php echo formatRupiah($originalPrice); ?></del></span>
                                    <span class="text-success ms-2"><?php echo formatRupiah($discountedPrice); ?></span>
                                    <span class="badge bg-danger ms-2">-<?php echo $discountPercent; ?>% Member</span>
                                </p>
                                <p class="text-muted small">
                                    <?php echo getMemberLevelBadge($memberLevel); ?> 
                                    (<?php echo $discountPercent; ?>% discount applied!)
                                </p>
                            <?php else: ?>
                                <p class="h3 py-2 text-success"><?php echo formatRupiah($originalPrice); ?></p>
                                <?php if($memberLevel != 'Guest'): ?>
                                    <p class="text-muted small">
                                        <?php echo getMemberLevelBadge($memberLevel); ?> 
                                        <a href="#" class="text-decoration-none">Upgrade for more discounts!</a>
                                    </p>
                                <?php else: ?>
                                    <p class="text-muted small">
                                        <a href="login.php" class="text-decoration-none">Login</a> as member to get <?php echo getMemberDiscount('Regular'); ?>% discount
                                    </p>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <h6 class="mt-4">Description:</h6>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                            
                            <hr>
                            
                            <!-- Add to Cart Form -->
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $discountedPrice; ?>">
                                <input type="hidden" name="original_price" value="<?php echo $originalPrice; ?>">
                                
                                <div class="row align-items-end">
                                    <div class="col-4">
                                        <label for="quantity" class="form-label">Quantity</label>
                                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="10">
                                    </div>
                                    <div class="col-4">
                                        <label for="size" class="form-label">Size</label>
                                        <select name="size" id="size" class="form-select">
                                            <option value="S">Small (S)</option>
                                            <option value="M">Medium (M)</option>
                                            <option value="L">Large (L)</option>
                                            <option value="XL">Extra Large (XL)</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <button type="submit" name="add_to_cart" class="btn btn-success btn-lg w-100">
                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ✅ MATERI COOKIE: Recently Viewed (diambil dari $_COOKIE, bukan session/database) -->
        <?php if (!empty($recentlyViewedProducts)): ?>
        <div class="container mt-5">
            <h5 class="border-bottom pb-2 mb-3"><i class="fa fa-clock-rotate-left"></i> Recently Viewed</h5>
            <div class="row">
                <?php foreach ($recentlyViewedProducts as $rv): ?>
                <div class="col-6 col-md-3 mb-3">
                    <a href="product-detail.php?id=<?php echo $rv['id']; ?>" class="text-decoration-none text-dark">
                        <img src="<?php echo $rv['image']; ?>" class="img-fluid rounded mb-2" style="height: 140px; width:100%; object-fit: cover;" alt="<?php echo htmlspecialchars($rv['name']); ?>">
                        <div class="small"><?php echo htmlspecialchars($rv['name']); ?></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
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
<script src="assets/js/templatemo.js"></script>
</body>
</html>