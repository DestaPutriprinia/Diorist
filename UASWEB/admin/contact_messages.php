<?php
require_once '../config/functions.php';
require_once '../config/Database.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance()->getConnection();

// --- Fungsi PROSEDURAL: Read semua pesan (looping akan dilakukan di HTML dengan foreach) ---
function ambilSemuaPesan($db) {
    $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- Fungsi PROSEDURAL: Read dengan Searching (poin f) ---
function cariPesan($db, $keyword) {
    $query = "SELECT * FROM contact_messages
              WHERE name LIKE :keyword
                 OR email LIKE :keyword
                 OR subject LIKE :keyword
                 OR comment LIKE :keyword
              ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    $like = '%' . $keyword . '%';
    $stmt->bindParam(':keyword', $like);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- Fungsi PROSEDURAL: hitung jumlah pesan belum dibaca (dipakai badge) ---
function hitungPesanBelumDibaca($db) {
    $stmt = $db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
    return $stmt->fetchColumn();
}

// Ambil keyword pencarian dari GET (poin GET)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Algoritma percabangan: pilih Read biasa atau Read dengan Search
if (!empty($keyword)) {
    $messages = cariPesan($db, $keyword);
} else {
    $messages = ambilSemuaPesan($db);
}

$unreadCount = hitungPesanBelumDibaca($db);

// Flash message dari redirect (update/delete)
$flash = isset($_SESSION['admin_flash']) ? $_SESSION['admin_flash'] : '';
unset($_SESSION['admin_flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Messages - <?php echo $siteName; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
    <style>
        .sidebar { min-height: 100vh; background: #1f4e79; }
        .sidebar .nav-link { color: #fff; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2a6b9c; border-radius: 5px; }
        .main-content { background: #f4f6f8; min-height: 100vh; }
        .msg-comment { max-width: 320px; white-space: normal; }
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
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact_messages.php"><i class="fa fa-envelope"></i> Messages
                        <?php if ($unreadCount > 0): ?><span class="badge bg-danger ms-1"><?php echo $unreadCount; ?></span><?php endif; ?>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php"><i class="fa fa-arrow-left"></i> Kembali ke Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
                </ul>
            </div>

            <div class="col-md-10 p-4 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Contact Messages</h2>
                    <span class="text-muted small">CRUD Prosedural (function biasa, bukan class)</span>
                </div>

                <?php if ($flash): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
                <?php endif; ?>

                <!-- ✅ FORM SEARCH (CRUD Searching - poin f) -->
                <form method="GET" action="contact_messages.php" class="d-flex mb-3" style="max-width:420px;">
                    <input type="text" name="keyword" class="form-control me-2" placeholder="Search name/email/subject/comment..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-outline-success"><i class="fa fa-search"></i></button>
                    <?php if (!empty($keyword)): ?>
                        <a href="contact_messages.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>

                <div class="card shadow">
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Subjek</th>
                                    <th>Pesan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($messages) > 0): ?>
                                    <?php // Looping (foreach) menampilkan array hasil query ?>
                                    <?php foreach ($messages as $m): ?>
                                    <tr class="<?php echo $m['status'] === 'unread' ? 'table-warning' : ''; ?>">
                                        <td><?php echo htmlspecialchars($m['name']); ?></td>
                                        <td><?php echo htmlspecialchars($m['email']); ?></td>
                                        <td><?php echo htmlspecialchars($m['subject']); ?></td>
                                        <td class="msg-comment"><?php echo htmlspecialchars($m['comment']); ?></td>
                                        <td>
                                            <?php if ($m['status'] === 'unread'): ?>
                                                <span class="badge bg-danger">Belum Dibaca</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Sudah Dibaca</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($m['created_at'])); ?></td>
                                        <td>
                                            <!-- Update status (procedural) -->
                                            <form method="POST" action="message_action.php" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Tandai <?php echo $m['status'] === 'unread' ? 'sudah dibaca' : 'belum dibaca'; ?>">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                            <!-- Delete (procedural) -->
                                            <form method="POST" action="message_action.php" class="d-inline" onsubmit="return confirm('Hapus pesan dari <?php echo htmlspecialchars($m['name']); ?>?');">
                                                <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pesan ditemukan.</td></tr>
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
