<?php
// admin/product_delete.php
// SEBELUMNYA FILE INI 0 BYTE (KOSONG) - fitur Delete produk belum ada sama sekali.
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

if ($product) {
    // Hapus file gambar dari server HANYA jika itu file upload produk (bukan gambar default template)
    if (strpos($product['image'], 'assets/img/products/') === 0) {
        $filePath = '../' . $product['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    if ($productObj->delete($id)) {
        $_SESSION['admin_flash'] = 'Product "' . $product['name'] . '" deleted successfully.';
    } else {
        $_SESSION['admin_flash'] = 'Failed to delete product.';
    }
} else {
    $_SESSION['admin_flash'] = 'Product not found.';
}

header('Location: products.php');
exit;
