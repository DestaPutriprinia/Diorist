<?php
// FIX: session_start() dibungkus pengecekan session_status().
// Sebelumnya jika file ini ter-include lebih dari sekali dalam request yang sama,
// PHP akan memunculkan notice "session already active".
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$siteName = "DIORIST";
$brandName = "CHRISTIAN DIOR";
$tagline = "Luxury Redefined - The Art of Elegance";
$emailAdmin = "contact@diorist.com";
$phoneAdmin = "+62 812-3456-7890";
$address = "Grand Indonesia, Jakarta 10660";

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserName() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : null;
}

// TAMBAHKAN FUNGSI INI UNTUK MENAMPILKAN RATING BINTANG
function tampilkanRating($rating) {
    $rating = floatval($rating);
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;
    
    $output = '<div class="rating mb-2">';
    
    // Bintang penuh
    for ($i = 0; $i < $fullStars; $i++) {
        $output .= '<i class="fa fa-star text-warning"></i>';
    }
    
    // Setengah bintang
    if ($halfStar) {
        $output .= '<i class="fa fa-star-half-alt text-warning"></i>';
    }
    
    // Bintang kosong
    for ($i = 0; $i < $emptyStars; $i++) {
        $output .= '<i class="fa fa-star text-secondary"></i>';
    }
    
    $output .= ' <span class="ms-1 text-muted small">(' . number_format($rating, 1) . ')</span>';
    $output .= '</div>';
    
    echo $output;
}

// FIX BUG KRITIS: sebelumnya function ini membandingkan $_SESSION['user_id']
// (angka ID dari tabel users, misal 1, 2, 3) dengan string 'admin'.
// Karena user_id TIDAK PERNAH berupa string 'admin', hasilnya SELALU false,
// sehingga admin/dashboard.php tidak pernah bisa diakses oleh siapapun.
// Perbaikan: gunakan session khusus 'role' yang diisi saat login (lihat login.php).
function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Fungsi generate order number
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
}

// Fungsi get member level badge
function getMemberLevelBadge($level) {
    $badges = [
        'Gold' => '<span class="badge bg-warning text-dark">👑 Gold</span>',
        'Silver' => '<span class="badge bg-secondary">🥈 Silver</span>',
        'Regular' => '<span class="badge bg-info">⭐ Regular</span>',
        'Guest' => '<span class="badge bg-light text-dark">👤 Guest</span>'
    ];
    return $badges[$level] ?? $badges['Guest'];
}

// Fungsi get member discount percentage
function getMemberDiscount($level) {
    $discounts = [
        'Gold' => 20,
        'Silver' => 10,
        'Regular' => 5,
        'Guest' => 0
    ];
    return $discounts[$level] ?? 0;
}

// ============================================
// ✅ MATERI COOKIE (sebelumnya belum ada sama sekali di project)
// Dipakai di product-detail.php untuk menyimpan "Recently Viewed".
// ============================================

// Menambahkan id produk ke cookie "recently_viewed" (menyimpan max 5 produk terakhir)
function tambahRecentlyViewed($productId) {
    $productId = (int) $productId;
    $existing = isset($_COOKIE['recently_viewed']) ? explode(',', $_COOKIE['recently_viewed']) : [];

    // Buang duplikat lalu taruh produk yang baru dilihat di paling depan
    $existing = array_diff($existing, [(string) $productId]);
    array_unshift($existing, $productId);

    // Batasi hanya 5 produk terakhir
    $existing = array_slice($existing, 0, 5);

    // Simpan cookie selama 7 hari, tersedia di seluruh folder project ('/')
    setcookie('recently_viewed', implode(',', $existing), time() + (7 * 24 * 60 * 60), '/');

    // Supaya bisa langsung dipakai di request yang sama tanpa reload
    $_COOKIE['recently_viewed'] = implode(',', $existing);
}

// Mengambil daftar id produk dari cookie "recently_viewed"
function getRecentlyViewedIds($excludeId = null) {
    if (!isset($_COOKIE['recently_viewed']) || $_COOKIE['recently_viewed'] === '') {
        return [];
    }
    $ids = array_map('intval', explode(',', $_COOKIE['recently_viewed']));
    if ($excludeId !== null) {
        $ids = array_filter($ids, function ($id) use ($excludeId) {
            return $id != (int) $excludeId;
        });
    }
    return $ids;
}
?>