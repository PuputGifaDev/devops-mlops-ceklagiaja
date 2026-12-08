<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// PROSES KEPUTUSAN REVIEW
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $decision = $_POST['decision'] ?? ''; // 'approved' atau 'revision'
    $notes = trim($_POST['notes'] ?? '');

    if (in_array($decision, ['approved', 'revision'])) {
        try {
            $pdo->beginTransaction();

            // 1. Update status inspeksi
            if ($decision === 'approved') {
                $stmt = $pdo->prepare("UPDATE inspections SET status = 'approved', approved_at = NOW(), review_notes = ? WHERE id = ?");
            } else {
                $stmt = $pdo->prepare("UPDATE inspections SET status = 'revision', review_notes = ? WHERE id = ?");
            }
            $stmt->execute([$notes, $id]);

            // 2. Catat riwayat review
            $stmtReview = $pdo->prepare("INSERT INTO inspection_reviews (inspection_id, reviewer_id, decision, notes) VALUES (?, ?, ?, ?)");
            $stmtReview->execute([$id, $_SESSION['user_id'], $decision, $notes]);

            // 3. Catat log
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, ?, 'inspections', ?, ?, ?, NOW())");
            $stmtLog->execute([$_SESSION['user_id'], strtoupper($decision), $id, "Admin " . currentUserName() . " memutuskan status $decision untuk inspeksi ID: $id", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

            $pdo->commit();
            $msg = $decision === 'approved' ? 'Inspeksi berhasil disetujui (Approved).' : 'Inspeksi dikembalikan kepada petugas untuk revisi.';
            setFlash('success', $msg);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            setFlash('danger', 'Gagal memproses review: ' . $e->getMessage());
        }
    }
}

// AMBIL DATA INSPEKSI
$stmt = $pdo->prepare("
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.address AS building_address, b.building_type, u.name AS user_name 
    FROM inspections i 
    JOIN buildings b ON b.id = i.building_id 
    JOIN users u ON u.id = i.assigned_user_id 
    WHERE i.id = ?
");
$stmt->execute([$id]);
$ins = $stmt->fetch();

if (!$ins) {
    echo "<div class='alert alert-danger'>Data inspeksi tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Ambil checklist details
$stmtDetail = $pdo->prepare("
    SELECT d.*, c.item_name, k.name AS category_name 
    FROM inspection_details d 
    JOIN checklist_items c ON c.id = d.checklist_item_id 
    JOIN inspection_categories k ON k.id = c.category_id 
    WHERE d.inspection_id = ? 
    ORDER BY k.sort_order, c.sort_order
");
$stmtDetail->execute([$id]);
$details = $stmtDetail->fetchAll();

// Ambil temuan
$stmtFindings = $pdo->prepare("
    SELECT f.*, 
           (SELECT COUNT(*) FROM finding_photos WHERE finding_id = f.id) as photo_count
    FROM inspection_findings f 
    WHERE f.inspection_id = ?
    ORDER BY CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END
");
$stmtFindings->execute([$id]);
$findings = $stmtFindings->fetchAll();

$pageTitle = 'Review Inspeksi: ' . $ins['inspection_number'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="mb-3">
    <a href="index.php" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Jadwal</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <!-- Informasi Ringkas Inspeksi -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Pengajuan Inspeksi</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">No. Inspeksi</dt>
                    <dd class="col-sm-8 font-monospace fw-bold text-primary"><?= htmlspecialchars($ins['inspection_number']) ?></dd>
                    
                    <dt class="col-sm-4 text-muted">Bangunan</dt>
                    <dd class="col-sm-8 fw-bold text-dark"><?= htmlspecialchars($ins['building_name']) ?> <span class="badge bg-secondary ms-1"><?= esc($ins['building_type'] ?: 'Umum') ?></span></dd>
                    
                    <dt class="col-sm-4 text-muted">Petugas Inspektur</dt>
                    <dd class="col-sm-8"><i class="bi bi-person-fill text-primary me-1"></i><?= htmlspecialchars($ins['user_name']) ?></dd>
                    
                    <dt class="col-sm-4 text-muted">Waktu Pengajuan</dt>
                    <dd class="col-sm-8"><?= $ins['submitted_at'] ? date('d F Y H:i', strtotime($ins['submitted_at'])) : '-' ?></dd>

                    <dt class="col-sm-4 text-muted">Catatan Petugas</dt>
                    <dd class="col-sm-8 border-start border-3 border-primary ps-3 bg-light py-2 rounded text-secondary">
                        <?= nl2br(htmlspecialchars($ins['general_notes'] ?: 'Tidak ada catatan umum dari petugas.')) ?>
                    </dd>
                </dl>
            </div>
        </div>

        <!-- Temuan Kerusakan -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Temuan Kerusakan Dilaporkan (<?= count($findings) ?>)</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($findings)): ?>
                    <div class="text-center py-4 text-muted small">Tidak ada temuan kerusakan yang dilaporkan.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Prioritas</th>
                                    <th>Temuan</th>
                                    <th>Lokasi</th>
                                    <th class="text-end pe-3">Foto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($findings as $f): ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-<?= $f['priority'] === 'critical' ? 'danger' : ($f['priority'] === 'high' ? 'warning text-dark' : 'info text-dark') ?>">
                                            <?= strtoupper($f['priority']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small text-dark"><?= esc($f['title']) ?></div>
                                        <small class="text-muted d-block"><?= esc($f['recommendation'] ?: '-') ?></small>
                                    </td>
                                    <td class="small text-muted"><?= esc($f['location_description']) ?></td>
                                    <td class="text-end pe-3">
                                        <span class="badge bg-light text-dark border"><?= $f['photo_count'] ?> foto</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Rincian Checklist -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check text-primary me-2"></i>Hasil Checklist Lapangan (<?= count($details) ?>)</h6>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-3">Parameter</th>
                            <th>Kondisi</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cat = '';
                        foreach ($details as $d): 
                            if ($cat !== $d['category_name']):
                                $cat = $d['category_name'];
                        ?>
                            <tr class="table-secondary">
                                <td colspan="3" class="ps-3 fw-bold small py-1 bg-light"><?= esc($cat) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="ps-3 small"><?= esc($d['item_name']) ?></td>
                            <td>
                                <?php 
                                    $cs = $d['condition_status'];
                                    if ($cs === 'good') echo '<span class="badge bg-success small">Baik</span>';
                                    elseif ($cs === 'attention') echo '<span class="badge bg-warning text-dark small">Perhatian</span>';
                                    elseif ($cs === 'damaged') echo '<span class="badge bg-danger small">Rusak</span>';
                                    else echo '<span class="badge bg-secondary small">Belum Cek</span>';
                                ?>
                            </td>
                            <td class="small text-muted"><?= esc($d['notes'] ?: '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan: Form Keputusan Admin -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm border-top border-4 border-warning sticky-top" style="top: 80px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-shield-check text-warning me-2"></i>Keputusan Review Dokumen</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Keputusan <span class="text-danger">*</span></label>
                        <select name="decision" class="form-select form-select-lg" required>
                            <option value="approved">✅ Setujui Inspeksi (Approved)</option>
                            <option value="revision">⚠️ Kembalikan untuk Revisi (Revision)</option>
                        </select>
                        <div class="form-text mt-1">Status disetujui akan mengesahkan laporan untuk dicetak resmi.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan Evaluasi / Instruksi Revisi</label>
                        <textarea name="notes" class="form-control" rows="5" placeholder="Tuliskan catatan verifikasi atau rincian hal-hal yang wajib direvisi oleh inspektur lapangan..."><?= esc($ins['review_notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Keputusan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
