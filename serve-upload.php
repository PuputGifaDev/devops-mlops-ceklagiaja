<?php
require_once __DIR__ . '/config/app.php';

// Tentukan folder tempat file disimpan
$uploadDir = __DIR__ . '/public/uploads/';

// Ambil nama file dari URL (contoh: serve-upload.php?file=foto123.jpg)
$filename = basename($_GET['file'] ?? '');

if (empty($filename)) {
    http_response_code(400);
    die('File tidak dispesifikasikan.');
}

$filepath = $uploadDir . $filename;

// Validasi 1: File harus ada
if (!file_exists($filepath)) {
    http_response_code(404);
    die('File tidak ditemukan.');
}

// Validasi 2: Pastikan ekstensinya hanya gambar yang diizinkan
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
$ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExtensions)) {
    http_response_code(403);
    die('Akses ditolak: Tipe file tidak diizinkan.');
}

// Tentukan MIME Type untuk header
$mimeTypes = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
    'svg'  => 'image/svg+xml'
];

// Kirim header dan tampilkan file
header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: public, max-age=86400'); // Cache gambar di browser selama 1 hari

readfile($filepath);
exit;
