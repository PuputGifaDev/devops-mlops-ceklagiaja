<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

requireRole('admin');
verifyCsrf();

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['building_type'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validasi dasar
    if (empty($code) || empty($name) || empty($address)) {
        setFlash('danger', 'Kode, nama, dan alamat bangunan wajib diisi.');
        header('Location: ../admin/buildings/create.php');
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO buildings (code, name, building_type, address, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$code, $name, $type, $address, currentUserId()]);
        setFlash('success', 'Data bangunan berhasil ditambahkan.');
        header('Location: ../admin/buildings/index.php');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal menambah bangunan. Kode mungkin sudah digunakan.');
        header('Location: ../admin/buildings/create.php');
    }
    exit;
}

if ($action === 'edit') {
    $id = (int) ($_POST['id'] ?? 0);
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['building_type'] ?? '');
    $address = trim($_POST['address'] ?? '');

    try {
        $stmt = $pdo->prepare("UPDATE buildings SET code = ?, name = ?, building_type = ?, address = ? WHERE id = ?");
        $stmt->execute([$code, $name, $type, $address, $id]);
        setFlash('success', 'Data bangunan berhasil diperbarui.');
        header('Location: ../admin/buildings/index.php');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal memperbarui bangunan.');
        header('Location: ../admin/buildings/edit.php?id=' . $id);
    }
    exit;
}

if ($action === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    try {
        // Berdasarkan PRD, disarankan nonaktifkan, bukan hapus permanen
        $stmt = $pdo->prepare("UPDATE buildings SET status = 'inactive' WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Bangunan berhasil dinonaktifkan.');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal menonaktifkan bangunan.');
    }
    header('Location: ../admin/buildings/index.php');
    exit;
}
?>