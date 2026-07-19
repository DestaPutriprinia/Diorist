<?php
require_once 'config/functions.php';
require_once 'config/Database.php';

// Jika sudah login, redirect ke home
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Koneksi database
    $db = Database::getInstance()->getConnection();

    // Cari user
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    
    $passwordValid = false;
    if ($user) {
        if (password_verify($password, $user['password'])) {
            $passwordValid = true;
        } elseif ($password === $user['password']) {
            $passwordValid = true; // legacy plaintext, sebaiknya migrasikan ke hash
        }
    }

    if ($user && $passwordValid) {

        // Set session dengan ID asli dari database (bukan string 'admin')
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['nama'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['email']     = $user['email'];

        // FIX BUG: role admin sekarang disimpan eksplisit di session,
        // dipakai oleh isAdmin() di config/functions.php
        $_SESSION['role'] = ($username === 'admin') ? 'admin' : 'user';

        // Tentukan level member (demo sederhana berbasis username)
        if ($username == 'admin') $_SESSION['member_level'] = 'Gold';
        elseif ($username == 'member') $_SESSION['member_level'] = 'Silver';
        else $_SESSION['member_level'] = 'Regular';

        // Redirect kembali ke halaman sebelumnya jika ada (misal dari checkout)
        $redirect = isset($_GET['redirect']) && $_GET['redirect'] === 'checkout' ? 'checkout.php' : 'index.php';
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $siteName; ?> - Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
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
            <div>
                <a href="login.php" class="btn btn-sm btn-outline-light">Login</a>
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
            </ul>
        </div>
    </div>
</nav>

<!-- Login Form -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">Login to Diorist</h3>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
                    
                    <hr>
                    <div class="text-center">
                        <p class="small">Use: <strong>admin</strong> / <strong>admin123</strong> (Gold Member)</p>
                        <p class="small">Use: <strong>member</strong> / <strong>member123</strong> (Silver Member)</p>
                        <p class="small">Use: <strong>user</strong> / <strong>user123</strong> (Regular Member)</p>
                        <p class="small mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                    </div>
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
                <p class="text-light">Copyright &copy; 2024 <?php echo $siteName; ?> | DESTA PUTRIPRINIA</p>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>