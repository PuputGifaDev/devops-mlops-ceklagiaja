<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT i.*, 
           b.name AS building_name, 
           b.code AS building_code,
           b.address AS building_address, 
           b.building_type,
           b.floors,
           b.area_m2,
           u.name AS inspector_name,
           u.email AS inspector_email,
           u.phone AS inspector_phone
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
    SELECT d.*, c.item_name, c.description AS item_desc, k.name AS category_name
    FROM inspection_details d
    JOIN checklist_items c ON c.id = d.checklist_item_id
    JOIN inspection_categories k ON k.id = c.category_id
    WHERE d.inspection_id = ?
    ORDER BY k.sort_order ASC, c.sort_order ASC
");
$stmtDetail->execute([$id]);
$details = $stmtDetail->fetchAll();

// Ambil temuan terkait inspeksi ini
$stmtFindings = $pdo->prepare("
    SELECT f.*, 
           (SELECT COUNT(*) FROM finding_photos WHERE finding_id = f.id) as photo_count
    FROM inspection_findings f
    WHERE f.inspection_id = ?
    ORDER BY CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END
");
$stmtFindings->execute([$id]);
$findings = $stmtFindings->fetchAll();

// Ambil riwayat review
$stmtReviews = $pdo->prepare("
    SELECT r.*, u.name AS reviewer_name
    FROM inspection_reviews r
    JOIN users u ON u.id = r.reviewer_id
    WHERE r.inspection_id = ?
    ORDER BY r.created_at DESC
");
$stmtReviews->execute([$id]);
$reviews = $stmtReviews->fetchAll();

$pageTitle = 'Detail Inspeksi: ' . $ins['inspection_number'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <a href="index.php" class="btn btn-light border btn-sm mb-2"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar</a>
        <h4 class="fw-bold mb-0">Inspeksi <?= htmlspecialchars($ins['inspection_number']) ?></h4>
    </div>
    <div class="d-flex gap-2">
        <?php if ($ins['status'] === 'pending_review'): ?>
            <a href="review.php?id=<?= $ins['id'] ?>" class="btn btn-warning fw-bold shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Review & Ambil Keputusan
            </a>
        <?php endif; ?>
        <?php if ($ins['status'] === 'approved'): ?>
            <a href="<?= BASE_URL ?>admin/reports/print.php?id=<?= $ins['id'] ?>" target="_blank" class="btn btn-dark shadow-sm">
                <i class="bi bi-printer me-1"></i> Cetak Laporan Resmi
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Header Info Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle fw-semibold">
                        <?= htmlspecialchars($ins['building_type'] ?: 'Umum') ?>
                    </span>
                    <span class="font-monospace text-muted small">[<?= htmlspecialchars($ins['building_code']) ?>]</span>
                </div>
                <h3 class="fw-bold text-dark mb-2"><?= htmlspecialchars($ins['building_name']) ?></h3>
                <p class="text-muted mb-0">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($ins['building_address']) ?>
                </p>
            </div>
            <div class="col-md-4 text-md-end border-md-start ps-md-4">
                <div class="text-muted small mb-1">Status Pemeriksaan:</div>
                <?php 
                    $st = $ins['status'];
                    $bClass = 'secondary';
                    if ($st == 'approved') $bClass = 'success';
                    elseif ($st == 'pending_review') $bClass = 'warning text-dark';
                    elseif ($st == 'revision') $bClass = 'danger';
                    elseif ($st == 'in_progress') $bClass = 'info text-dark';
                    elseif ($st == 'scheduled') $bClass = 'primary';
                ?>
                <span class="badge bg-<?= $bClass ?> fs-6 px-3 py-2 mb-2 d-inline-block">
                    <?= strtoupper(str_replace('_', ' ', $st)) ?>
                </span>
                <div class="small text-muted">Tanggal: <?= date('d F Y', strtotime($ins['scheduled_date'])) ?></div>
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">Petugas Inspektur</div>
                <div class="fw-bold text-dark"><i class="bi bi-person-circle text-primary me-1"></i><?= htmlspecialchars($ins['inspector_name']) ?></div>
                <div class="small text-muted"><?= htmlspecialchars($ins['inspector_phone'] ?: '-') ?></div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">Judul / Tipe Inspeksi</div>
                <div class="fw-bold text-dark"><?= htmlspecialchars($ins['title'] ?: 'Inspeksi Kelaikan') ?></div>
                <div class="small text-muted"><?= htmlspecialchars($ins['inspection_type'] ?: 'Rutin') ?></div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">Waktu Pelaksanaan</div>
                <div class="fw-bold text-dark">
                    <?= $ins['started_at'] ? date('d/m/Y H:i', strtotime($ins['started_at'])) : 'Belum dimulai' ?>
                </div>
                <div class="small text-muted">Kirim: <?= $ins['submitted_at'] ? date('d/m/Y H:i', strtotime($ins['submitted_at'])) : '-' ?></div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">Waktu Disetujui</div>
                <div class="fw-bold text-success">
                    <?= $ins['approved_at'] ? date('d/m/Y H:i', strtotime($ins['approved_at'])) : '-' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Catatan Petugas & Catatan Review -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-chat-left-text text-primary me-2"></i>Catatan Umum Petugas</h6>
            </div>
            <div class="card-body">
                <div class="p-3 bg-light rounded border text-secondary" style="min-height: 100px;">
                    <?= nl2br(htmlspecialchars($ins['general_notes'] ?: 'Belum ada catatan dari petugas.')) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clipboard2-check text-success me-2"></i>Catatan Reviewer / Admin</h6>
            </div>
            <div class="card-body">
                <div class="p-3 bg-light rounded border text-secondary" style="min-height: 100px;">
                    <?= nl2br(htmlspecialchars($ins['review_notes'] ?: 'Belum ada catatan review atau permintaan revisi.')) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Temuan Kerusakan -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Temuan Kerusakan Terkait (<?= count($findings) ?>)</h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($findings)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-check-circle text-success fs-3 d-block mb-1"></i>
                Tidak ada temuan kerusakan yang dicatat dalam inspeksi ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Prioritas</th>
                            <th>Judul Temuan</th>
                            <th>Lokasi Kerusakan</th>
                            <th>Status Tindak Lanjut</th>
                            <th class="text-end pe-4">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($findings as $f): ?>
                        <tr>
                            <td class="ps-4">
                                <?php 
                                    $pBadge = 'secondary';
                                    if ($f['priority'] == 'critical') $pBadge = 'danger';
                                    elseif ($f['priority'] == 'high') $pBadge = 'warning text-dark';
                                    elseif ($f['priority'] == 'medium') $pBadge = 'info text-dark';
                                ?>
                                <span class="badge bg-<?= $pBadge ?>"><?= strtoupper($f['priority']) ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= htmlspecialchars($f['title']) ?></div>
                                <?php if ($f['photo_count'] > 0): ?>
                                    <small class="text-primary"><i class="bi bi-image me-1"></i><?= $f['photo_count'] ?> Foto terlampir</small>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars($f['location_description']) ?></td>
                            <td>
                                <?php 
                                    $stBadge = 'secondary';
                                    if ($f['follow_up_status'] == 'open') $stBadge = 'danger';
                                    elseif ($f['follow_up_status'] == 'in_progress') $stBadge = 'warning text-dark';
                                    elseif ($f['follow_up_status'] == 'completed') $stBadge = 'success';
                                ?>
                                <span class="badge bg-<?= $stBadge ?>"><?= strtoupper(str_replace('_', ' ', $f['follow_up_status'])) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= BASE_URL ?>admin/findings/show.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Rincian Hasil Checklist Pemeriksaan -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-list-check text-primary me-2"></i>Rincian Hasil Checklist Pemeriksaan</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" width="35%">Item Pemeriksaan</th>
                        <th width="20%">Status Kondisi</th>
                        <th width="45%">Catatan Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $curCategory = '';
                    foreach ($details as $d): 
                        if ($curCategory !== $d['category_name']):
                            $curCategory = $d['category_name'];
                    ?>
                        <tr class="table-secondary">
                            <td colspan="3" class="ps-4 fw-bold py-2 text-dark">
                                <i class="bi bi-folder2 me-2"></i><?= htmlspecialchars($curCategory) ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-medium text-dark"><?= htmlspecialchars($d['item_name']) ?></div>
                            <?php if ($d['item_desc']): ?>
                                <small class="text-muted"><?= htmlspecialchars($d['item_desc']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $cStatus = $d['condition_status'];
                                if ($cStatus === 'good') {
                                    echo '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Baik (Good)</span>';
                                } elseif ($cStatus === 'attention') {
                                    echo '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>Perlu Perhatian</span>';
                                } elseif ($cStatus === 'damaged') {
                                    echo '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rusak (Damaged)</span>';
                                } else {
                                    echo '<span class="badge bg-secondary"><i class="bi bi-dash me-1"></i>Belum Dicek</span>';
                                }
                            ?>
                        </td>
                        <td class="text-muted small">
                            <?= htmlspecialchars($d['notes'] ?: '-') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
