<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

requireRole('admin');
verifyCsrf();

$action = $_POST['action'] ?? '';

if ($action === 'update') {
    $finding_id = (int) ($_POST['finding_id'] ?? 0);
    $status = $_POST['status'] ?? 'open';
    $notes = trim($_POST['notes'] ?? '');
    $target_date = !empty($_POST['target_date']) ? $_POST['target_date'] : null;

    try {
        $pdo->beginTransaction();

        // 1. Catat riwayat di tabel follow_ups
        $stmt = $pdo->prepare("INSERT INTO follow_ups (finding_id, created_by, status, notes, target_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$finding_id, currentUserId(), $status, $notes, $target_date]);

        // 2. Update status utama di tabel inspection_findings
        $update = $pdo->prepare("UPDATE inspection_findings SET follow_up_status = ? WHERE id = ?");
        $update->execute([$status, $finding_id]);

        $pdo->commit();
        setFlash('success', 'Status tindak lanjut berhasil diperbarui.');
        header('Location: ../admin/follow-ups/index.php');

    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal memperbarui tindak lanjut.');
        header('Location: ../admin/follow-ups/update.php?id=' . $finding_id);
    }
    exit;
}
?>