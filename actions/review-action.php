<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

requireRole('admin');
verifyCsrf();

$inspection_id = (int) ($_POST['inspection_id'] ?? 0);
$decision = $_POST['decision'] ?? ''; // 'approved' atau 'revision'
$notes = trim($_POST['notes'] ?? '');

if (!in_array($decision, ['approved', 'revision'])) {
    die('Keputusan tidak valid.');
}

try {
    $pdo->beginTransaction();

    // 1. Update status inspeksi
    if ($decision === 'approved') {
        $stmt = $pdo->prepare("UPDATE inspections SET status = 'approved', approved_at = NOW(), review_notes = ? WHERE id = ?");
    } else {
        $stmt = $pdo->prepare("UPDATE inspections SET status = 'revision', review_notes = ? WHERE id = ?");
    }
    $stmt->execute([$notes, $inspection_id]);

    // 2. Catat riwayat review
    $stmtReview = $pdo->prepare("INSERT INTO inspection_reviews (inspection_id, reviewer_id, decision, notes) VALUES (?, ?, ?, ?)");
    $stmtReview->execute([$inspection_id, currentUserId(), $decision, $notes]);

    // 3. Catat activity log
    $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, ?, 'inspections', ?, ?, ?, NOW())");
    $stmtLog->execute([currentUserId(), strtoupper($decision), $inspection_id, "Admin " . currentUserName() . " memberi keputusan $decision untuk inspeksi ID: $inspection_id", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

    $pdo->commit();
    
    $msg = $decision === 'approved' ? 'Inspeksi berhasil disetujui.' : 'Inspeksi telah dikembalikan untuk revisi.';
    setFlash('success', $msg);
    header('Location: ../admin/inspections/index.php');

} catch (PDOException $e) {
    $pdo->rollBack();
    setFlash('danger', 'Gagal memproses review: ' . $e->getMessage());
    header('Location: ../admin/inspections/review.php?id=' . $inspection_id);
}
exit;
?>
