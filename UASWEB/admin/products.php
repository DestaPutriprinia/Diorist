<?php
// admin/products.php
// SEBELUMNYA FILE INI 0 BYTE (KOSONG) - halaman kelola produk (READ + Search) belum ada.
require_once '../config/functions.php';
require_once '../config/Database.php';
require_once '../classes/Product.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$productObj = new Product($db);

// ✅ SEARCHING DI CRUD (poin f) - admin bisa mencari produk berdasarkan nama/kategori/deskripsi
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (!empty($keyword)) {
    $stmt = $productObj->search($keyword);
} else {
    $stmt = $productObj->read();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Flash message dari redirect (add/edit/delete)
$flash = isset($_SESSION['admin_flash']) ? $_SESSION['admin_flash'] : '';
unset($_SESSION['admin_flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Products - <?php echo $siteName; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
    <style>
        .sidebar { min-height: 100vh; background: #1f4e79; }
        .sidebar .nav-link { color: #fff; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2a6b9c; border-radius: 5px; }
        .main-content { background: #f4f6f8; min-height: 100vh; }
        .prod-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="p-3 text-white">
                    <h4 class="text-success"><?php echo $brandName; ?></h4>
                    <p class="small text-light">Admin Panel</p>
                </div>
                <ul class="nav flex-column p-2">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="products.php"><i class="fa fa-box"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_messages.php"><i class="fa fa-envelope"></i> Messages</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php"><i class="fa fa-arrow-left"></i> Kembali ke Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
                </ul>
            </div>

            <div class="col-md-10 p-4 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Manage Products</h2>
                    <a href="product_add.php" class="btn btn-success"><i class="fa fa-plus"></i> Add Product</a>
                </div>

                <?php if ($flash): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
                <?php endif; ?>

                <!-- ✅ FORM SEARCH (CRUD Searching) -->
                <form method="GET" action="products.php" class="d-flex mb-3" style="max-width:400px;">
                    <input type="text" name="keyword" class="form-control me-2" placeholder="Search product name/category..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-outline-success"><i class="fa fa-search"></i></button>
                    <?php if (!empty($keyword)): ?>
                        <a href="products.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>

                <div class="card shadow">
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Rating</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($products) > 0): ?>
                                    <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><img src="../<?php echo htmlspecialchars($p['image']); ?>" class="prod-thumb" alt=""></td>
                                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($p['category']); ?></span></td>
                                        <td><?php echo formatRupiah($p['price']); ?></td>
                                        <td><?php echo (int)$p['stock']; ?></td>
                                        <td><?php echo number_format($p['rating'], 1); ?></td>
                                        <td>
                                            <a href="product_edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fa fa-pen"></i></a>
                                            <a href="product_delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center text-muted py-4">No products found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/jquery-1.11.0.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
