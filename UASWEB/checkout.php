<?php
require_once 'config/functions.php';
require_once 'config/Database.php';
require_once 'classes/Order.php';
require_once 'classes/PaymentAdapter.php';
require_once 'classes/Observer.php';

// Cek login
if (!isLoggedIn()) {
    header('Location: login.php?redirect=checkout');
    exit;
}

// Cek cart
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$order = new Order($db);

$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';

$error = '';
$success = '';

// Proses Checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paymentMethod = $_POST['payment_method'];
    $shippingAddress = trim($_POST['shipping_address']);
    
    // Validasi
    if (empty($shippingAddress)) {
        $error = 'Shipping address is required!';
    } elseif (empty($paymentMethod)) {
        $error = 'Please select a payment method!';
    } else {
        try {
            // Hitung total
            $total = 0;
            $items = [];
            foreach ($_SESSION['cart'] as $item) {
                $items[] = [
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ];
                $total += $item['price'] * $item['quantity'];
            }
            
            // Buat order
            $result = $order->create(
                $_SESSION['user_id'],
                $items,
                $total,
                $shippingAddress,
                $paymentMethod
            );
            
            // Proses pembayaran dengan Adapter Pattern
            $paymentAdapter = PaymentAdapterFactory::create($paymentMethod);
            $paymentResult = $paymentAdapter->processPayment($total, $result['order_id']);
            
            // Simpan status pembayaran
            if ($paymentResult['status'] == 'success' || $paymentResult['status'] == 'approved' || $paymentResult['status'] == 'paid') {
                // Update order status
                $order->updateStatus($result['order_id'], 'paid');
                
                // Kosongkan cart
                $_SESSION['cart'] = [];
                
                $success = "Order #{$result['order_number']} created successfully! Payment {$paymentResult['status']}.";
            } else {
                $error = "Payment failed. Please try again.";
            }
            
        } catch (Exception $e) {
            $error = "Checkout failed: " . $e->getMessage();
        }
    }
}

// Hitung total untuk display
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - Checkout</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap" rel="stylesheet">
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
                <li class="nav-item"><a class="nav-link active" href="checkout.php">Checkout</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Checkout Content -->
<div class="container py-5">
    <h1 class="h1 mb-4">Checkout</h1>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            <h4>✅ <?php echo $success; ?></h4>
            <p>You will receive email confirmation shortly.</p>
            <a href="profile.php" class="btn btn-success">View My Orders</a>
        </div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php else: ?>
        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-5 order-lg-2">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <div>
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                                <small class="text-muted d-block">Size: <?php echo $item['size']; ?> x <?php echo $item['quantity']; ?></small>
                            </div>
                            <span><?php echo formatRupiah($item['price'] * $item['quantity']); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between py-3">
                            <strong>Total</strong>
                            <strong class="text-success h5"><?php echo formatRupiah($total); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Checkout Form -->
            <div class="col-lg-7 order-lg-1">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Shipping & Payment</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <!-- Shipping Address -->
                            <div class="mb-4">
                                <label for="shipping_address" class="form-label fw-bold">Shipping Address *</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required placeholder="Enter your shipping address"><?php echo $address; ?></textarea>
                            </div>
                            
                            <!-- Payment Method dengan Adapter Pattern -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Payment Method *</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check p-3 border rounded mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" checked>
                                            <label class="form-check-label" for="bank_transfer">
                                                <i class="fas fa-university text-success"></i>
                                                <span class="d-block">Bank Transfer</span>
                                                <small class="text-muted">BCA / BNI / Mandiri</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check p-3 border rounded mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card">
                                            <label class="form-check-label" for="credit_card">
                                                <i class="fas fa-credit-card text-primary"></i>
                                                <span class="d-block">Credit Card</span>
                                                <small class="text-muted">Visa / Mastercard</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check p-3 border rounded mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" id="e_wallet" value="e_wallet">
                                            <label class="form-check-label" for="e_wallet">
                                                <i class="fas fa-mobile-alt text-warning"></i>
                                                <span class="d-block">E-Wallet</span>
                                                <small class="text-muted">GoPay / OVO / Dana</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-2">
                                <i class="fa fa-check"></i> Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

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
                <p class="text-light">Copyright &copy; 2024 <?php echo $siteName; ?> | DESTA PUTRIPRINIA</p>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>