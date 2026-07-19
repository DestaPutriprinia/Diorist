<?php
require_once 'config/functions.php';
require_once 'config/Database.php';
require_once 'classes/Product.php';

$db = Database::getInstance()->getConnection();
$productObj = new Product($db);

// AMBIL PARAMETER
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : 'all';

//  MATERI $_REQUEST: dropdown "sort" pada shop.php dikirim lewat GET (link href),
$sort = isset($_REQUEST['sort']) ? trim($_REQUEST['sort']) : 'default';
$allowedSort = ['default', 'price_asc', 'price_desc', 'name_asc'];
if (!in_array($sort, $allowedSort)) {
    $sort = 'default';
}

//  LOGIKA FILTER (ALGORITMA PERCABANGAN)
if (!empty($keyword) && $category != 'all') {
    // Search + Category
    $stmt = $productObj->searchByCategory($keyword, $category, $sort);
} elseif (!empty($keyword)) {
    // Search only
    $stmt = $productObj->search($keyword, $sort);
} elseif ($category != 'all') {
    // Category only
    $stmt = $productObj->readByCategory($category, $sort);
} else {
    // All products
    $stmt = $productObj->read($sort);
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - Shop Collection</title>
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
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ============================================ -->
<!-- PAGE HEADER -->
<!-- ============================================ -->
<div class="container-fluid bg-light py-5">
    <div class="col-md-6 m-auto text-center">
        <h1 class="h1">Our Collections</h1>
        <p>Discover the latest Dior luxury collection</p>
    </div>
</div>

<!-- ============================================ -->
<!-- SHOP CONTENT -->
<!-- ============================================ -->
<div class="container py-5">
    <div class="row">
        <!-- ============================================ -->
        <!-- SIDEBAR: CATEGORIES -->
        <!-- ============================================ -->
        <div class="col-lg-3">
            <h2 class="h4 pb-3 border-bottom">Categories</h2>
            <ul class="list-unstyled">
                <li class="pb-2">
                    <a class="text-decoration-none d-block py-2 px-3 rounded <?php echo ($category == 'all') ? 'bg-success text-white' : 'text-dark bg-light'; ?>" 
                       href="shop.php?category=all">
                        <i class="fa fa-th-list me-2"></i> All Products
                        <?php if($category == 'all'): ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($products); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="pb-2">
                    <a class="text-decoration-none d-block py-2 px-3 rounded <?php echo ($category == 'Bags') ? 'bg-success text-white' : 'text-dark bg-light'; ?>" 
                       href="shop.php?category=Bags">
                        <i class="fa fa-briefcase me-2"></i> Bags
                        <?php if($category == 'Bags'): ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($products); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="pb-2">
                    <a class="text-decoration-none d-block py-2 px-3 rounded <?php echo ($category == 'Shoes') ? 'bg-success text-white' : 'text-dark bg-light'; ?>" 
                       href="shop.php?category=Shoes">
                        <i class="fa fa-shoe-prints me-2"></i> Shoes
                        <?php if($category == 'Shoes'): ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($products); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="pb-2">
                    <a class="text-decoration-none d-block py-2 px-3 rounded <?php echo ($category == 'Accessories') ? 'bg-success text-white' : 'text-dark bg-light'; ?>" 
                       href="shop.php?category=Accessories">
                        <i class="fa fa-gem me-2"></i> Accessories
                        <?php if($category == 'Accessories'): ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($products); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="pb-2">
                    <a class="text-decoration-none d-block py-2 px-3 rounded <?php echo ($category == 'Clothing') ? 'bg-success text-white' : 'text-dark bg-light'; ?>" 
                       href="shop.php?category=Clothing">
                        <i class="fa fa-tshirt me-2"></i> Clothing
                        <?php if($category == 'Clothing'): ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($products); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
            
            <!-- ============================================ -->
            <!-- SEARCH FORM (di Sidebar) -->
            <!-- ============================================ -->
            <div class="mt-4">
                <h5 class="mb-2"><i class="fa fa-search"></i> Search</h5>
                <form method="GET" action="shop.php" class="d-flex">
                    <input type="hidden" name="category" value="<?php echo $category; ?>">
                    <input type="text" name="keyword" class="form-control me-2" 
                           placeholder="Search products..." 
                           value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
                <?php if(!empty($keyword)): ?>
                    <a href="shop.php?category=<?php echo $category; ?>" class="text-muted small mt-2 d-block">
                        <i class="fa fa-times"></i> Clear search
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- ============================================ -->
            <!-- MEMBER DISCOUNT BOX -->
            <!-- ============================================ -->
            <div class="mt-4 p-3 bg-light rounded">
                <h5><i class="fa fa-tags"></i> Member Discount</h5>
                <p class="small mb-2">👑 Gold: 20% | 🥈 Silver: 10% | ⭐ Regular: 5%</p>
                <?php if(isLoggedIn()): ?>
                    <span class="badge bg-success w-100 py-2">
                        <i class="fa fa-check"></i> Active: <?php echo $memberLevel; ?> Member
                    </span>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-success w-100">
                        <i class="fa fa-sign-in"></i> Login to get discount
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- PRODUCTS GRID -->
        <!-- ============================================ -->
        <div class="col-lg-9">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="shop.php" class="text-decoration-none">Shop</a></li>
                    <?php if($category != 'all'): ?>
                        <li class="breadcrumb-item active"><?php echo ucfirst($category); ?></li>
                    <?php endif; ?>
                    <?php if(!empty($keyword)): ?>
                        <li class="breadcrumb-item active">Search: "<?php echo htmlspecialchars($keyword); ?>"</li>
                    <?php endif; ?>
                </ol>
            </nav>
            
            <!-- Info & Sort -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="text-muted">
                        Showing <strong><?php echo count($products); ?></strong> products
                        <?php if($category != 'all'): ?>
                            in <strong class="text-success"><?php echo ucfirst($category); ?></strong>
                        <?php endif; ?>
                        <?php if(!empty($keyword)): ?>
                            for "<strong><?php echo htmlspecialchars($keyword); ?></strong>"
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <select class="form-select w-50 d-inline-block" 
                            onchange="location.href='shop.php?category=<?php echo urlencode($category); ?>&keyword=<?php echo urlencode($keyword); ?>&sort='+this.value">
                        <option value="default" <?php echo $sort == 'default' ? 'selected' : ''; ?>>Default</option>
                        <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                    </select>
                </div>
            </div>
            
            <!-- Products -->
            <div class="row">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $product): 
                        // Hitung diskon jika user login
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
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                                   class="h6 text-decoration-none text-dark d-block">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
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
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm btn-outline-success">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fa fa-search fa-3x text-muted mb-3 d-block"></i>
                        <h4>No products found</h4>
                        <p class="text-muted">Try adjusting your search or filter.</p>
                        <a href="shop.php" class="btn btn-success">
                            <i class="fa fa-arrow-left"></i> View All Products
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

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