<?php

require_once '../config/functions.php';
require_once '../config/Database.php';
require_once '../classes/Product.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$productObj = new Product($db);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = $productObj->readById($id);

if (!$product) {
    $_SESSION['admin_flash'] = 'Product not found.';
    header('Location: products.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float) ($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $stock       = (int) ($_POST['stock'] ?? 0);
    $rating      = (float) ($_POST['rating'] ?? 4.5);

    if (empty($name) || empty($category) || $price <= 0) {
        $error = 'Nama, kategori, dan harga wajib diisi dengan benar!';
    } else {
        // Default: pertahankan gambar lama kecuali admin upload gambar baru
        $imagePath = $product['image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt)) {
                $error = 'Format gambar harus jpg, jpeg, png, atau webp!';
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2MB!';
            } else {
                $newFileName = 'product_' . uniqid() . '.' . $ext;
                $uploadTarget = '../assets/img/products/' . $newFileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadTarget)) {
                    // Hapus gambar lama jika itu file upload produk sebelumnya (bukan gambar default template)
                    $oldFile = '../' . $product['image'];
                    if (strpos($product['image'], 'assets/img/products/') === 0 && file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                    $imagePath = 'assets/img/products/' . $newFileName;
                } else {
                    $error = 'Gagal mengupload gambar baru.';
                }
            }
        }

        if (empty($error)) {
            $data = [
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image' => $imagePath,
                'rating' => $rating,
                'stock' => $stock
            ];

            if ($productObj->update($data)) {
                $_SESSION['admin_flash'] = 'Product "' . $name . '" updated successfully.';
                header('Location: products.php');
                exit;
            } else {
                $error = 'Gagal memperbarui produk.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product - <?php echo $siteName; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
    <style>
        .sidebar { min-height: 100vh; background: #1f4e79; }
        .sidebar .nav-link { color: #fff; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2a6b9c; border-radius: 5px; }
        .main-content { background: #f4f6f8; min-height: 100vh; }
        .current-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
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
                    <h2>Edit Product</h2>
                    <a href="products.php" class="btn btn-outline-secondary"><i class="fa fa-arrow-left"></i> Back</a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-3">
                            <img src="../<?php echo htmlspecialchars($product['image']); ?>" class="current-img" alt="Current image">
                        </div>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category *</label>
                                    <select name="category" class="form-select" required>
                                        <?php $cats = ['Bags', 'Shoes', 'Accessories', 'Clothing']; ?>
                                        <?php $selectedCat = $_POST['category'] ?? $product['category']; ?>
                                        <?php foreach ($cats as $c): ?>
                                            <option value="<?php echo $c; ?>" <?php echo ($selectedCat == $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Price (Rp) *</label>
                                    <input type="number" name="price" class="form-control" min="0" step="1000" value="<?php echo htmlspecialchars($_POST['price'] ?? $product['price']); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock</label>
                                    <input type="number" name="stock" class="form-control" min="0" value="<?php echo htmlspecialchars($_POST['stock'] ?? $product['stock']); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Rating</label>
                                    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?php echo htmlspecialchars($_POST['rating'] ?? $product['rating']); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? $product['description']); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Replace Image (optional, jpg/png/webp, max 2MB)</label>
                                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success mt-4"><i class="fa fa-save"></i> Update Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/jquery-1.11.0.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
