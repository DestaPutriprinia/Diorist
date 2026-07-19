<?php
require_once '../config/functions.php';
require_once '../config/Database.php';
require_once '../classes/Order.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$orderObj = new Order($db);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$order = $orderObj->getOrderById($id);

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Update status order (Algoritma Percabangan sederhana + Update CRUD OOP)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $newStatus = $_POST['status'];
    $allowedStatus = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
    if (in_array($newStatus, $allowedStatus)) {
        $orderObj->updateStatus($id, $newStatus);
        header('Location: order_detail.php?id=' . $id);
        exit;
    }
}

$items = $orderObj->getOrderItems($id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Detail - <?php echo $siteName; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
    <style>
        .sidebar { min-height: 100vh; background: #1f4e79; }
        .sidebar .nav-link { color: #fff; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2a6b9c; border-radius: 5px; }
        .main-content { background: #f4f6f8; min-height: 100vh; }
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
                    <li class="nav-item"><a class="nav-link" href="products.php"><i class="fa fa-box"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link active" href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_messages.php"><i class="fa fa-envelope"></i> Messages</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php"><i class="fa fa-arrow-left"></i> Kembali ke Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
                </ul>
            </div>

            <div class="col-md-10 p-4 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Order Detail</h2>
                    <a href="orders.php" class="btn btn-outline-secondary"><i class="fa fa-arrow-left"></i> Back</a>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow mb-3">
                            <div class="card-header bg-white"><strong>Order Info</strong></div>
                            <div class="card-body">
                                <p><strong>Order #:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                                <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                                <p><strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                                <p><strong>Total:</strong> <?php echo formatRupiah($order['total_amount']); ?></p>
                            </div>
                        </div>

                        <div class="card shadow">
                            <div class="card-header bg-white"><strong>Update Status</strong></div>
                            <div class="card-body">
                                <form method="POST" action="" class="d-flex gap-2">
                                    <select name="status" class="form-select">
                                        <?php $statuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled']; ?>
                                        <?php foreach ($statuses as $s): ?>
                                            <option value="<?php echo $s; ?>" <?php echo ($order['status'] == $s) ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-success">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-header bg-white"><strong>Items</strong></div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                            <td><?php echo (int)$item['quantity']; ?></td>
                                            <td><?php echo formatRupiah($item['price']); ?></td>
                                            <td><?php echo formatRupiah($item['price'] * $item['quantity']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/jquery-1.11.0.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
