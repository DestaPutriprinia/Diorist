<?php
require_once 'config/functions.php';
require_once 'config/Database.php';
require_once 'classes/Order.php';
$memberLevel = isset($_SESSION['member_level']) ? $_SESSION['member_level'] : 'Guest';

// Cek apakah user sudah login
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$orderObj = new Order($db);
$myOrders = $orderObj->getOrdersByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - My Profile</title>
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
                <li class="nav-item"><a class="nav-link active" href="profile.php">My Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart 🛒</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">My Profile</h4>
                </div>
                
                <div class="card-body">
                    <!-- ============================================ -->
                    <!-- ✅ BAGIAN INI UNTUK MENAMPILKAN NOTIFIKASI CHECKOUT -->
                    <!-- ============================================ -->
                    <?php if(isset($_GET['pesan'])): ?>
                        <div class="alert alert-success">
                            <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($_GET['pesan']); ?>
                        </div>
                    <?php endif; ?>
                    <!-- ============================================ -->
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Username:</div>
                        <div class="col-md-8"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : $_SESSION['user_id']; ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Full Name:</div>
                        <div class="col-md-8"><?php echo $_SESSION['user_name']; ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Member Level:</div>
                        <div class="col-md-8">
                            <span class="badge bg-success"><?php echo $_SESSION['member_level']; ?></span>
                            <?php if($_SESSION['member_level'] == 'Gold'): ?>
                                <span class="text-muted ms-2">(20% discount on all items!)</span>
                            <?php elseif($_SESSION['member_level'] == 'Silver'): ?>
                                <span class="text-muted ms-2">(10% discount on all items!)</span>
                            <?php elseif($_SESSION['member_level'] == 'Regular'): ?>
                                <span class="text-muted ms-2">(5% discount on all items!)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Email:</div>
                        <div class="col-md-8"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : $_SESSION['user_id'] . '@diorluxe.com'; ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Phone:</div>
                        <div class="col-md-8"><?php echo $phoneAdmin; ?></div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                    <a href="shop.php" class="btn btn-success">Continue Shopping</a>
                </div>
            </div>

            
            <div class="card shadow mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">My Orders</h5>
                </div>
                <div class="card-body">
                    <?php if (count($myOrders) > 0): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myOrders as $o): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($o['order_number']); ?></td>
                                    <td><?php echo formatRupiah($o['total_amount']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $o['status'] == 'paid' ? 'bg-success' : ($o['status'] == 'pending' ? 'bg-warning' : 'bg-secondary'); ?>">
                                            <?php echo htmlspecialchars($o['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted mb-0">You haven't placed any orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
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
                <p class="text-light">Copyright &copy; 2024 <?php echo $siteName; ?> | DESTA PUTRIPRINIA </p>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>