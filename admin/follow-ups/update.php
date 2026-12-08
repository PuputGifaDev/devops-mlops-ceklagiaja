<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// PROSES SIMPAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $status = $_POST['status'] ?? 'open';
    $notes = trim($_POST['notes'] ?? '');
    $target_date = !empty($_POST['target_date']) ? $_POST['target_date'] : null;

    if (empty($notes)) {
        setFlash('danger', 'Catatan tindak lanjut wajib diisi.');
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Insert ke riwayat follow_ups
            $stmt = $pdo->prepare("INSERT INTO follow_ups (finding_id, created_by, status, notes, target_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$id, currentUserId(), $status, $notes, $target_date]);

            // 2. Update status utama di tabel inspection_findings
            $update = $pdo->prepare("UPDATE inspection_findings SET follow_up_status = ?, resolved_at = ? WHERE id = ?");
            $resolvedAt = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
            $update->execute([$status, $resolvedAt, $id]);

            $pdo->commit();
            setFlash('success', 'Status tindak lanjut berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            setFlash('danger', 'Gagal memperbarui tindak lanjut.');
        }
    }
}

// AMBIL DATA
$stmt = $pdo->prepare("SELECT f.*, b.name AS building_name FROM inspection_findings f JOIN inspections i ON i.id = f.inspection_id JOIN buildings b ON b.id = i.building_id WHERE f.id = ?");
$stmt->execute([$id]);
$finding = $stmt->fetch();

// Ambil riwayat
$stmtHistory = $pdo->prepare("SELECT fu.*, u.name AS admin_name FROM follow_ups fu JOIN users u ON u.id = fu.created_by WHERE fu.finding_id = ? ORDER BY fu.created_at DESC");
$stmtHistory->execute([$id]);
$history = $stmtHistory->fetchAll();

if (!$finding) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageTitle = 'Update Tindak Lanjut';
include __DIR__ . '/../../includes/header.php';
?>

<div class="mb-3">
    <a href="index.php" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <!-- Form Update -->
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Tindak Lanjut</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded border">
                    <div class="small text-muted mb-1">Temuan:</div>
                    <div class="fw-bold"><?= htmlspecialchars($finding['title']) ?></div>
                    <div class="small text-muted mt-2">Bangunan: <?= htmlspecialchars($finding['building_name']) ?></div>
                </div>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Status Penanganan <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="open" <?= $finding['follow_up_status'] === 'open' ? 'selected' : '' ?>>Open (Belum ditangani)</option>
                            <option value="in_progress" <?= $finding['follow_up_status'] === 'in_progress' ? 'selected' : '' ?>>In Progress (Sedang ditangani)</option>
                            <option value="completed" <?= $finding['follow_up_status'] === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                            <option value="not_actionable" <?= $finding['follow_up_status'] === 'not_actionable' ? 'selected' : '' ?>>Not Actionable (Tidak dapat ditindaklanjuti)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Target Selesai (Opsional)</label>
                        <input type="date" name="target_date" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan Progress <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Jelaskan tindakan yang sudah dilakukan..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send"></i> Simpan Tindak Lanjut</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Timeline -->
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Riwayat Penanganan</h6>
            </div>
            <div class="card-body">
                <?php if (empty($history)): ?>
                    <div class="text-muted text-center py-4 small">Belum ada riwayat penanganan.</div>
                <?php else: ?>
                    <?php foreach ($history as $h): ?>
                        <div class="border-start border-2 border-secondary ps-3 pb-4 position-relative" style="margin-left: 10px;">
                            <div class="position-absolute bg-secondary rounded-circle" style="width: 10px; height: 10px; left: -6px; top: 6px;"></div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-light text-dark border"><?= strtoupper($h['status']) ?></span>
                                <span class="small text-muted"><?= date('d/m/y H:i', strtotime($h['created_at'])) ?></span>
                            </div>
                            <div class="small fw-medium">Oleh: <?= htmlspecialchars($h['admin_name']) ?></div>
                            <div class="small text-muted mt-1">"<?= htmlspecialchars($h['notes']) ?>"</div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>