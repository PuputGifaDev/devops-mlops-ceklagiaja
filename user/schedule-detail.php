<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT i.*, 
           b.name AS building_name, 
           b.code AS building_code,
           b.address AS building_address, 
           b.building_type,
           b.floors,
           b.construction_year,
           b.area_m2,
           b.description AS building_desc
    FROM inspections i
    JOIN buildings b ON b.id = i.building_id
    WHERE i.id = ? AND i.assigned_user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$ins = $stmt->fetch();

if (!$ins) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan atau Anda tidak memiliki hak akses.</div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Ambil jumlah temuan
$stmtFindings = $pdo->prepare("SELECT * FROM inspection_findings WHERE inspection_id = ?");
$stmtFindings->execute([$id]);
$findings = $stmtFindings->fetchAll();

$pageTitle = 'Detail Jadwal: ' . $ins['inspection_number'];
include __DIR__ . '/../includes/header.php';
?>

<div class="mb-3">
    <a href="schedules.php" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal</a>
</div>

<?php if ($ins['status'] === 'revision' && $ins['review_notes']): ?>
    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-start gap-3 mb-4">
        <i class="bi bi-exclamation-triangle-fill fs-3 text-danger flex-shrink-0 mt-1"></i>
        <div>
            <h5 class="fw-bold mb-1">Perhatian: Laporan Memerlukan Revisi</h5>
            <div class="mb-0 text-dark"><?= nl2br(esc($ins['review_notes'])) ?></div>
            <small class="text-muted d-block mt-2">Silakan perbaiki checklist atau lengkapi bukti foto sebelum mengirimkan kembali.</small>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Informasi Bangunan -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-building text-primary me-2"></i>Informasi Bangunan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle fw-semibold">
                        <?= esc($ins['building_type'] ?: 'Umum') ?>
                    </span>
                    <span class="font-monospace text-muted small">[<?= esc($ins['building_code']) ?>]</span>
                </div>
                <h3 class="fw-bold text-dark mb-2"><?= esc($ins['building_name']) ?></h3>
                <p class="text-muted mb-4"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= nl2br(esc($ins['building_address'])) ?></p>

                <div class="row g-3 pt-3 border-top">
                    <div class="col-sm-4">
                        <div class="small text-muted mb-1">Jumlah Lantai</div>
                        <div class="fw-bold"><?= $ins['floors'] ? esc($ins['floors']) . ' Lantai' : '-' ?></div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted mb-1">Tahun Pembangunan</div>
                        <div class="fw-bold"><?= esc($ins['construction_year'] ?: '-') ?></div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted mb-1">Luas Area Total</div>
                        <div class="fw-bold"><?= $ins['area_m2'] ? esc($ins['area_m2']) . ' m²' : '-' ?></div>
                    </div>
                </div>

                <?php if ($ins['building_desc']): ?>
                    <div class="mt-4 pt-3 border-top">
                        <div class="small text-muted mb-1">Deskripsi Tambahan Bangunan</div>
                        <p class="small text-secondary mb-0"><?= nl2br(esc($ins['building_desc'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ringkasan Temuan Kerusakan -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-exclamation-octagon text-danger me-2"></i>Temuan Kerusakan Terkait (<?= count($findings) ?>)</h6>
                <a href="findings.php?inspection_id=<?= $ins['id'] ?>" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-list me-1"></i> Kelola Temuan
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($findings)): ?>
                    <div class="text-center py-4 text-muted small">
                        Belum ada temuan kerusakan yang dicatat untuk inspeksi ini.
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($findings as $f): ?>
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-<?= $f['priority'] === 'critical' ? 'danger' : ($f['priority'] === 'high' ? 'warning text-dark' : 'info text-dark') ?>">
                                        <?= strtoupper($f['priority']) ?>
                                    </span>
                                    <small class="text-muted"><?= date('d M Y', strtotime($f['created_at'])) ?></small>
                                </div>
                                <h6 class="fw-bold mb-1 text-dark"><?= esc($f['title']) ?></h6>
                                <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i><?= esc($f['location_description']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Panel Aksi Petugas -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-check2-square text-primary me-2"></i>Status & Tindakan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="small text-muted mb-1">No. Registrasi Inspeksi</div>
                    <div class="font-monospace fw-bold text-primary fs-5"><?= esc($ins['inspection_number']) ?></div>
                </div>

                <div class="mb-3">
                    <div class="small text-muted mb-1">Jadwal Tanggal</div>
                    <div class="fw-semibold text-dark"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y', strtotime($ins['scheduled_date'])) ?></div>
                </div>

                <div class="mb-4">
                    <div class="small text-muted mb-1">Status Saat Ini</div>
                    <?php 
                        $st = $ins['status'];
                        $bClass = 'secondary';
                        if ($st === 'approved') $bClass = 'success';
                        elseif ($st === 'pending_review') $bClass = 'warning text-dark';
                        elseif ($st === 'revision') $bClass = 'danger';
                        elseif ($st === 'in_progress') $bClass = 'info text-dark';
                        elseif ($st === 'scheduled') $bClass = 'primary';
                    ?>
                    <span class="badge bg-<?= $bClass ?> px-3 py-2 fs-6">
                        <?= strtoupper(str_replace('_', ' ', $st)) ?>
                    </span>
                </div>

                <hr>

                <?php if (in_array($ins['status'], ['scheduled', 'in_progress', 'revision'])): ?>
                    <a href="inspection-form.php?id=<?= $ins['id'] ?>" class="btn btn-primary w-100 py-2 fw-bold mb-2 shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i> <?= $ins['status'] === 'scheduled' ? 'Mulai Inspeksi Sekarang' : 'Lanjutkan Isi Form' ?>
                    </a>
                    <a href="finding-form.php?inspection_id=<?= $ins['id'] ?>" class="btn btn-outline-danger w-100 py-2 fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i> Catat Temuan Kerusakan
                    </a>
                <?php else: ?>
                    <div class="alert alert-secondary py-2 small mb-2 text-center">
                        <i class="bi bi-lock-fill me-1"></i> Form telah dikirim & dikunci
                    </div>
                    <?php if ($ins['status'] === 'approved'): ?>
                        <a href="<?= BASE_URL ?>public/reports/print.php?id=<?= $ins['id'] ?>" target="_blank" class="btn btn-dark w-100">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
