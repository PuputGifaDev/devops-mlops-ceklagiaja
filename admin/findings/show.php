<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// Ambil data temuan beserta info inspeksi dan bangunan
$query = "
    SELECT f.*, i.inspection_number, i.scheduled_date, b.name AS building_name, b.address AS building_address, u.name AS inspector_name
    FROM inspection_findings f
    JOIN inspections i ON i.id = f.inspection_id
    JOIN buildings b ON b.id = i.building_id
    JOIN users u ON u.id = i.assigned_user_id
    WHERE f.id = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$id]);
$finding = $stmt->fetch();

if (!$finding) {
    echo "<div class='alert alert-danger'>Data temuan tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Ambil foto temuan (jika ada)
$stmtPhotos = $pdo->prepare("SELECT * FROM finding_photos WHERE finding_id = ?");
$stmtPhotos->execute([$id]);
$photos = $stmtPhotos->fetchAll();

// Ambil riwayat tindak lanjut
$stmtFollowUps = $pdo->prepare("
    SELECT fu.*, u.name AS admin_name 
    FROM follow_ups fu
    JOIN users u ON u.id = fu.created_by
    WHERE fu.finding_id = ? 
    ORDER BY fu.created_at DESC
");
$stmtFollowUps->execute([$id]);
$followUps = $stmtFollowUps->fetchAll();

$pageTitle = 'Detail Temuan: ' . $finding['title'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="index.php" class="btn btn-light border btn-sm mb-1"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Temuan</a>
        <h4 class="fw-bold mb-0">Detail Temuan Kerusakan</h4>
    </div>
    <div>
        <a href="<?= BASE_URL ?>admin/follow-ups/update.php?id=<?= $finding['id'] ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-tools me-1"></i> Update Tindak Lanjut
        </a>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Info Temuan -->
    <div class="col-lg-7 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Kerusakan</h5>
                <?php 
                    $prioBadge = 'secondary';
                    if($finding['priority'] == 'critical') $prioBadge = 'danger';
                    elseif($finding['priority'] == 'high') $prioBadge = 'warning text-dark';
                    elseif($finding['priority'] == 'medium') $prioBadge = 'info text-dark';
                ?>
                <span class="badge bg-<?= $prioBadge ?> px-3 py-1">PRIORITAS: <?= strtoupper($finding['priority']) ?></span>
            </div>
            <div class="card-body">
                <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($finding['title']) ?></h4>
                
                <div class="row mb-4 g-3">
                    <div class="col-sm-6">
                        <div class="small text-muted mb-1">Lokasi Kerusakan</div>
                        <div class="fw-medium text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($finding['location_description']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted mb-1">Tanggal Ditemukan</div>
                        <div class="fw-medium text-dark"><i class="bi bi-calendar-event me-1"></i> <?= date('d F Y', strtotime($finding['created_at'])) ?></div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="small text-muted mb-2 fw-semibold">Deskripsi Kerusakan Fisik</div>
                    <div class="p-3 bg-light rounded border text-secondary">
                        <?= nl2br(htmlspecialchars($finding['description'])) ?>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="small text-muted mb-2 fw-semibold">Rekomendasi Tindakan / Perbaikan</div>
                    <div class="p-3 bg-primary bg-opacity-10 text-primary-emphasis rounded border border-primary-subtle">
                        <i class="bi bi-lightbulb text-warning me-2 fs-5 align-middle"></i>
                        <?= nl2br(htmlspecialchars($finding['recommendation'] ?: 'Tidak ada rekomendasi spesifik.')) ?>
                    </div>
                </div>

                <?php if ($finding['follow_up_status'] === 'completed' && $finding['resolution_notes']): ?>
                    <div class="mb-4">
                        <div class="small text-muted mb-2 fw-semibold">Catatan Penyelesaian (Resolved)</div>
                        <div class="p-3 bg-success bg-opacity-10 text-success-emphasis rounded border border-success-subtle">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <?= nl2br(htmlspecialchars($finding['resolution_notes'])) ?>
                            <small class="d-block text-muted mt-2">Diselesaikan pada: <?= date('d F Y H:i', strtotime($finding['resolved_at'])) ?></small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Galeri Foto -->
                <div>
                    <div class="small text-muted mb-2 fw-semibold"><i class="bi bi-camera me-1"></i>Dokumentasi Foto Bukti (<?= count($photos) ?>)</div>
                    <?php if (empty($photos)): ?>
                        <div class="text-muted small fst-italic p-3 bg-light rounded border text-center">Tidak ada foto yang dilampirkan untuk temuan ini.</div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($photos as $p): 
                                $imgSrc = BASE_URL . 'serve-upload.php?file=' . urlencode(basename($p['file_path']));
                            ?>
                                <div class="col-sm-6 col-md-4">
                                    <div class="card h-100 border shadow-none overflow-hidden">
                                        <a href="<?= $imgSrc ?>" target="_blank" title="Klik untuk memperbesar">
                                            <img src="<?= $imgSrc ?>" class="card-img-top" alt="Foto Temuan" style="height: 140px; width: 100%; object-fit: cover;">
                                        </a>
                                        <?php if ($p['caption']): ?>
                                            <div class="card-body p-2 bg-light">
                                                <small class="text-muted text-truncate d-block" title="<?= esc($p['caption']) ?>"><?= esc($p['caption']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Info Inspeksi & Riwayat Tindak Lanjut -->
    <div class="col-lg-5 mb-4">
        <!-- Info Inspeksi -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-building me-2 text-primary"></i>Konteks Bangunan & Inspeksi</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted small">No. Inspeksi</span>
                        <a href="<?= BASE_URL ?>admin/inspections/show.php?id=<?= $finding['inspection_id'] ?>" class="font-monospace fw-bold text-decoration-none">
                            <?= htmlspecialchars($finding['inspection_number']) ?> <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                        </a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted small">Nama Bangunan</span>
                        <span class="fw-bold text-end text-dark"><?= htmlspecialchars($finding['building_name']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted small">Inspektor Pelapor</span>
                        <span class="fw-medium"><i class="bi bi-person-badge text-primary me-1"></i><?= htmlspecialchars($finding['inspector_name']) ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Riwayat Tindak Lanjut -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Tindak Lanjut</h6>
                <?php 
                    $statusBadge = 'secondary';
                    if($finding['follow_up_status'] == 'open') $statusBadge = 'danger';
                    elseif($finding['follow_up_status'] == 'in_progress') $statusBadge = 'warning text-dark';
                    elseif($finding['follow_up_status'] == 'completed') $statusBadge = 'success';
                ?>
                <span class="badge bg-<?= $statusBadge ?>"><?= str_replace('_', ' ', strtoupper($finding['follow_up_status'])) ?></span>
            </div>
            <div class="card-body">
                <?php if (empty($followUps)): ?>
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-hourglass text-secondary fs-3 d-block mb-1"></i>
                        Belum ada riwayat pembaruan tindak lanjut untuk temuan ini.
                    </div>
                <?php else: ?>
                    <div class="timeline ps-2">
                        <?php foreach ($followUps as $fu): ?>
                            <div class="border-start border-2 border-primary ps-3 pb-3 position-relative" style="margin-left: 6px;">
                                <!-- Titik Timeline -->
                                <div class="position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -7px; top: 4px;"></div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-light text-dark border"><?= str_replace('_', ' ', strtoupper($fu['status'])) ?></span>
                                    <span class="small text-muted"><?= date('d M Y H:i', strtotime($fu['created_at'])) ?></span>
                                </div>
                                <div class="small fw-semibold text-dark mb-1"><i class="bi bi-person-fill text-muted me-1"></i><?= htmlspecialchars($fu['admin_name']) ?></div>
                                <div class="small text-secondary bg-light p-2 rounded border"><?= nl2br(htmlspecialchars($fu['notes'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="mt-3 pt-3 border-top text-center">
                    <a href="<?= BASE_URL ?>admin/follow-ups/update.php?id=<?= $finding['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Catatan Tindak Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
