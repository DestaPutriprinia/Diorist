<?php
require_once 'config/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';

$message = isset($_SESSION['cart_message']) ? $_SESSION['cart_message'] : '';
unset($_SESSION['cart_message']); // flash message: tampil sekali lalu hilang

// ============================================
// 🛒 ADD TO CART
// ============================================
if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $product_name = trim($_POST['product_name']);
    $product_price = (float)$_POST['product_price'];
    $original_price = (float)$_POST['original_price'];
    $quantity = (int)$_POST['quantity'];
    $size = trim($_POST['size']);
    
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id && $item['size'] == $size) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'original_price' => $original_price,
            'quantity' => $quantity,
            'size' => $size
        ];
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit;
}

if (isset($_POST['update_cart'])) {
    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $index => $qty) {
            $qty = (int)$qty;
            if ($qty > 0 && isset($_SESSION['cart'][$index])) {
                $_SESSION['cart'][$index]['quantity'] = $qty;
            }
        }
    }
    // Flash message sederhana lewat session, ditampilkan sekali lalu dibersihkan
    $_SESSION['cart_message'] = 'Cart updated successfully.';
    header('Location: cart.php');
    exit;
}

if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

// ============================================
// 📊 HITUNG TOTAL DAN DISKON
// ============================================
$total = 0;
$totalOriginal = 0;
$totalDiscount = 0;
$totalItems = 0;

foreach ($_SESSION['cart'] as $item) {
    $original = isset($item['original_price']) ? $item['original_price'] : $item['price'];
    $totalOriginal += $original * $item['quantity'];
    $total += $item['price'] * $item['quantity'];
    $totalItems += $item['quantity'];
}
$totalDiscount = $totalOriginal - $total;
$discountPercent = 0;
if ($memberLevel == 'Gold') $discountPercent = 20;
elseif ($memberLevel == 'Silver') $discountPercent = 10;
elseif ($memberLevel == 'Regular') $discountPercent = 5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - Shopping Cart</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <style>
        .original-price { text-decoration: line-through; color: #999; font-size: 14px; }
        .discount-price { color: #28a745; font-weight: bold; }
        .member-badge { background: #fff3cd; padding: 5px 15px; border-radius: 20px; display: inline-block; }
    </style>
</head>
<body>

<!-- Top Navbar -->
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
                        <span class="badge bg-warning text-dark me-2"><?php echo $discountPercent; ?>% OFF</span>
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
                <li class="nav-item"><a class="nav-link active" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Cart Content -->
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h1">Shopping Cart</h1>
        <?php if($totalItems > 0 && $memberLevel != 'Guest'): ?>
            <div class="member-badge">
                <i class="fa fa-gem text-warning"></i> <strong><?php echo $memberLevel; ?> Member</strong>
                <span class="badge bg-success ms-2"><?php echo $discountPercent; ?>% OFF</span>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- NOTIFIKASI -->
    <?php if($message): ?>
        <div class="alert alert-success text-center py-4">
            <h4 class="alert-heading"><i class="fa fa-check-circle"></i> Success!</h4>
            <p class="mb-0"><?php echo $message; ?></p>
            <hr>
            <a href="shop.php" class="btn btn-success">Continue Shopping</a>
        </div>
    <?php elseif (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info text-center py-5">
            <h4>Your cart is empty</h4>
            <a href="shop.php" class="btn btn-success mt-3">Continue Shopping</a>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['cart'])): ?>
        <form method="POST" action="">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Original Price</th>
                            <th>Discount</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $index => $item): 
                            $originalPrice = isset($item['original_price']) ? $item['original_price'] : $item['price'];
                            $discountAmount = $originalPrice - $item['price'];
                            $subtotal = $item['price'] * $item['quantity'];
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($item['size']); ?></span></td>
                            <td class="original-price"><?php echo formatRupiah($originalPrice); ?></td>
                            <td class="text-danger">
                                <?php if($discountAmount > 0): ?>
                                    -<?php echo formatRupiah($discountAmount); ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="discount-price"><?php echo formatRupiah($item['price']); ?></td>
                            <td><input type="number" name="quantity[<?php echo $index; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="10" class="form-control" style="width: 80px;"></td>
                            <td><?php echo formatRupiah($subtotal); ?></td>
                            <td><a href="cart.php?remove=<?php echo $index; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove item?')">Remove</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <button type="submit" name="update_cart" class="btn btn-warning">Update Cart</button>
                    <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                </div>
                <div class="col-md-6 text-end">
                    <div class="card">
                        <div class="card-body">
                            <h5>Cart Summary</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td>Subtotal:</td>
                                    <td class="text-end"><?php echo formatRupiah($total); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Discount:</td>
                                    <td class="text-end text-danger">-<?php echo formatRupiah($totalDiscount); ?></td>
                                </tr>
                                <tr class="border-top">
                                    <td><strong>Total:</strong></td>
                                    <td class="text-end"><strong><?php echo formatRupiah($total); ?></strong></td>
                                </tr>
                            </table>
                            <?php if(isLoggedIn()): ?>
                                <a href="checkout.php" class="btn btn-success w-100">Proceed to Checkout</a>
                            <?php else: ?>
                                <a href="login.php?redirect=checkout" class="btn btn-secondary w-100">Login to Checkout</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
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
</body>
</html>