<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

requireRole('admin');
verifyCsrf();

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $building_id = (int) ($_POST['building_id'] ?? 0);
    $assigned_user_id = (int) ($_POST['assigned_user_id'] ?? 0);
    $scheduled_date = $_POST['scheduled_date'] ?? '';
    $title = trim($_POST['title'] ?? '');
    
    // Generate Nomor Inspeksi
    $inspection_number = 'INS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

    try {
        $pdo->beginTransaction();

        // 1. Buat record inspeksi
        $stmt = $pdo->prepare("INSERT INTO inspections (inspection_number, building_id, assigned_user_id, created_by, title, scheduled_date, status) VALUES (?, ?, ?, ?, ?, ?, 'scheduled')");
        $stmt->execute([$inspection_number, $building_id, $assigned_user_id, currentUserId(), $title, $scheduled_date]);
        
        $inspection_id = $pdo->lastInsertId();

        // 2. Salin (Snapshot) checklist items ke inspection_details
        // Mengambil semua checklist aktif
        $stmtItems = $pdo->query("SELECT id FROM checklist_items WHERE is_active = 1");
        $items = $stmtItems->fetchAll();

        $stmtDetail = $pdo->prepare("INSERT INTO inspection_details (inspection_id, checklist_item_id, condition_status) VALUES (?, ?, 'not_checked')");
        foreach ($items as $item) {
            $stmtDetail->execute([$inspection_id, $item['id']]);
        }

        $pdo->commit();
        setFlash('success', 'Jadwal inspeksi berhasil dibuat beserta checklist.');
        header('Location: ../admin/inspections/index.php');

    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal membuat jadwal inspeksi: ' . $e->getMessage());
        header('Location: ../admin/inspections/create.php');
    }
    exit;
}
?>