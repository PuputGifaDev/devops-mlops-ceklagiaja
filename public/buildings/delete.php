<?php
require_once __DIR__ . '/../../config/app.php';

// HANYA BOLEH DIAKSES VIA POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Metode tidak diizinkan.');
}

verifyCsrf(); // Validasi token

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    try {
        // Nonaktifkan bangunan (soft delete) sesuai standar PRD
        $stmt = $pdo->prepare("UPDATE buildings SET status = 'inactive' WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Bangunan berhasil dinonaktifkan.');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal menonaktifkan bangunan.');
    }
}

header('Location: index.php');
exit;
?>