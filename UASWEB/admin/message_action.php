<?php
// admin/message_action.php
// ============================================================
// ✅ CRUD PROSEDURAL: Update & Delete (function biasa, bukan method class)
// Menerima POST dari admin/contact_messages.php
// ============================================================
require_once '../config/functions.php';
require_once '../config/Database.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance()->getConnection();

// --- Fungsi PROSEDURAL: Update status pesan (unread <-> read) ---
function updateStatusPesan($db, $id) {
    // Ambil status sekarang dulu (Read sebelum Update)
    $stmt = $db->prepare("SELECT status FROM contact_messages WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetchColumn();

    if ($current === false) {
        return false; // data tidak ditemukan
    }

    // Algoritma percabangan: tentukan status baru
    $newStatus = ($current === 'unread') ? 'read' : 'unread';

    $update = $db->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
    return $update->execute([$newStatus, $id]);
}

// --- Fungsi PROSEDURAL: Delete pesan ---
function hapusPesan($db, $id) {
    $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
    return $stmt->execute([$id]);
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Algoritma percabangan (switch): pilih aksi CRUD yang dijalankan
if ($id > 0) {
    switch ($action) {
        case 'toggle_status':
            if (updateStatusPesan($db, $id)) {
                $_SESSION['admin_flash'] = 'Status pesan berhasil diperbarui.';
            } else {
                $_SESSION['admin_flash'] = 'Gagal memperbarui status pesan.';
            }
            break;

        case 'delete':
            if (hapusPesan($db, $id)) {
                $_SESSION['admin_flash'] = 'Pesan berhasil dihapus.';
            } else {
                $_SESSION['admin_flash'] = 'Gagal menghapus pesan.';
            }
            break;

        default:
            $_SESSION['admin_flash'] = 'Aksi tidak dikenal.';
    }
} else {
    $_SESSION['admin_flash'] = 'ID pesan tidak valid.';
}

header('Location: contact_messages.php');
exit;
