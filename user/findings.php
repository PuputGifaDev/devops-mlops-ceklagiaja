<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$ins_id = (int)($_GET['inspection_id'] ?? 0);

// Cek akses ke inspeksi ini
$stmtCheck = $pdo->prepare("
    SELECT i.*, b.name AS building_name, b.code AS building_code 
    FROM inspections i 
    JOIN buildings b ON b.id = i.building_id 
    WHERE i.id = ? AND i.assigned_user_id = ?
");
$stmtCheck->execute([$ins_id, $_SESSION['user_id']]);
$ins = $stmtCheck->fetch();

if (!$ins) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Akses ditolak atau inspeksi tidak ditemukan.</div><a href='schedules.php' class='btn btn-primary'>Kembali ke Jadwal</a></div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = 'Temuan Kerusakan: ' . $ins['building_name'];
include __DIR__ . '/../includes/header.php';

// Ambil temuan
$stmtF = $pdo->prepare("
    SELECT f.*, 
           (SELECT COUNT(*) FROM finding_photos WHERE finding_id = f.id) as photo_count
    FROM inspection_findings f 
    WHERE f.inspection_id = ? 
    ORDER BY CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END, f.created_at DESC
");
$stmtF->execute([$ins_id]);
$findings = $stmtF->fetchAll();

// Ambil semua foto untuk temuan-temuan ini
$findingIds = array_column($findings, 'id');
$photosByFinding = [];
if (!empty($findingIds)) {
    $inClause = implode(',', array_map('intval', $findingIds));
    $photos = $pdo->query("SELECT * FROM finding_photos WHERE finding_id IN ($inClause)")->fetchAll();
    foreach ($photos as $ph) {
        $photosByFinding[$ph['finding_id']][] = $ph;
    }
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <a href="inspection-form.php?id=<?= $ins_id ?>" class="btn btn-light border btn-sm mb-1"><i class="bi bi-arrow-left me-1"></i> Kembali ke Form Inspeksi</a>
        <h4 class="fw-bold mb-0">Temuan Kerusakan Bangunan</h4>
        <small class="text-muted">Bangunan: <b><?= esc($ins['building_name']) ?></b> | No: <span class="font-monospace fw-bold text-primary"><?= esc($ins['inspection_number']) ?></span></small>
    </div>
    <div class="d-flex gap-2">
        <?php if(in_array($ins['status'], ['in_progress', 'revision', 'scheduled'])): ?>
            <a href="finding-form.php?inspection_id=<?= $ins_id ?>" class="btn btn-danger fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Catat Temuan Baru
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <?php if(empty($findings)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-shield-check text-success display-4 d-block mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Temuan Kerusakan</h5>
                    <p class="text-muted small mb-3">Belum ada temuan kerusakan yang dicatat pada pemeriksaan bangunan ini.</p>
                    <?php if(in_array($ins['status'], ['in_progress', 'revision', 'scheduled'])): ?>
                        <a href="finding-form.php?inspection_id=<?= $ins_id ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> Catat Temuan Pertama
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach($findings as $f): 
            $fPhotos = $photosByFinding[$f['id']] ?? [];
            $borderCol = 'secondary';
            $pBadge = 'secondary';
            if ($f['priority'] === 'critical') { $borderCol = 'danger'; $pBadge = 'danger'; }
            elseif ($f['priority'] === 'high') { $borderCol = 'warning'; $pBadge = 'warning text-dark'; }
            elseif ($f['priority'] === 'medium') { $borderCol = 'info'; $pBadge = 'info text-dark'; }
        ?>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm border-start border-4 border-<?= $borderCol ?>">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <span class="badge bg-<?= $pBadge ?> fw-semibold"><?= strtoupper($f['priority']) ?> PRIORITY</span>
                        <span class="badge bg-light text-dark border small">Status: <?= strtoupper(str_replace('_', ' ', $f['follow_up_status'])) ?></span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-2"><?= esc($f['title']) ?></h5>
                        <div class="small text-danger fw-medium mb-3"><i class="bi bi-geo-alt-fill me-1"></i><?= esc($f['location_description']) ?></div>
                        
                        <p class="small text-secondary mb-3"><?= nl2br(esc($f['description'])) ?></p>

                        <?php if($f['recommendation']): ?>
                            <div class="p-2 rounded bg-light border border-secondary border-opacity-25 small mb-3">
                                <strong class="text-primary"><i class="bi bi-lightbulb me-1"></i>Rekomendasi:</strong><br>
                                <?= nl2br(esc($f['recommendation'])) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Foto Dokumentasi -->
                        <?php if (!empty($fPhotos)): ?>
                            <div class="pt-2 border-top">
                                <div class="small text-muted mb-2 fw-semibold"><i class="bi bi-images me-1"></i>Foto Dokumentasi (<?= count($fPhotos) ?>):</div>
                                <div class="row g-2">
                                    <?php foreach ($fPhotos as $ph): 
                                        $imgUrl = BASE_URL . 'serve-upload.php?file=' . urlencode(basename($ph['file_path']));
                                    ?>
                                        <div class="col-4">
                                            <a href="<?= $imgUrl ?>" target="_blank" title="Klik untuk memperbesar">
                                                <img src="<?= $imgUrl ?>" class="img-fluid rounded border" alt="Foto Temuan" style="height: 80px; width: 100%; object-fit: cover;">
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white border-top py-2 d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="bi bi-calendar-event me-1"></i><?= date('d M Y H:i', strtotime($f['created_at'])) ?></small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="mt-4 pt-3 border-top d-flex gap-2">
    <a href="inspection-form.php?id=<?= $ins_id ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali ke Form Inspeksi</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
