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

// ✅ SEARCHING DI CRUD (poin f) - cari order berdasarkan order_number atau nama customer
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (!empty($keyword)) {
    $orders = $orderObj->searchOrders($keyword);
} else {
    $orders = $orderObj->getAllOrders();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Orders - <?php echo $siteName; ?></title>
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
                <h2 class="mb-4">Manage Orders</h2>

                <!-- ✅ FORM SEARCH (CRUD Searching) -->
                <form method="GET" action="orders.php" class="d-flex mb-3" style="max-width:400px;">
                    <input type="text" name="keyword" class="form-control me-2" placeholder="Search order # or customer..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-outline-success"><i class="fa fa-search"></i></button>
                    <?php if (!empty($keyword)): ?>
                        <a href="orders.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>

                <div class="card shadow">
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($orders) > 0): ?>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                        <td><?php echo formatRupiah($order['total_amount']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $order['status'] == 'paid' ? 'bg-success' : ($order['status'] == 'pending' ? 'bg-warning' : 'bg-secondary'); ?>">
                                                <?php echo htmlspecialchars($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">No orders found.</td></tr>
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
