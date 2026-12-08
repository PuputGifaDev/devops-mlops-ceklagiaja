<?php
// Panggil konfigurasi (untuk BASE_URL)
require_once __DIR__ . '/config/config.php';

// Cek apakah pengunjung sudah login
if (isset($_SESSION['user_id'])) {
    // Jika SUDAH login, arahkan ke Dashboard sesuai role
    if ($_SESSION['role'] === 'admin') {
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . 'user/dashboard.php');
    }
} else {
    // Jika BELUM login (pengunjung publik), arahkan ke Landing Page / Katalog Bangunan
    // Pastikan folder dan file ini ada sesuai struktur Anda
    header('Location: ' . BASE_URL . 'public/buildings/index.php');
}
exit;
?>