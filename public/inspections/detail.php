<?php
require_once __DIR__ . '/../../config/app.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT f.*, i.inspection_number, i.scheduled_date, b.name AS building_name, b.address AS building_address, u.name AS inspector_name
    FROM inspection_findings f
    JOIN inspections i ON i.id = f.inspection_id
    JOIN buildings b ON b.id = i.building_id
    JOIN users u ON u.id = i.assigned_user_id
    WHERE f.id = ? AND i.status = 'approved'
");
$stmt->execute([$id]);
$finding = $stmt->fetch();

if (!$finding) {
    die('Laporan temuan tidak ditemukan atau belum diverifikasi.');
}

// Ambil foto
$stmtPhotos = $pdo->prepare("SELECT * FROM finding_photos WHERE finding_id = ?");
$stmtPhotos->execute([$id]);
$photos = $stmtPhotos->fetchAll();

$pageTitle = 'Detail Laporan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="list.php">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <h6 class="text-primary fw-bold mb-1"><?= esc($finding['inspection_number']) ?></h6>
                                <h2 class="fw-bold mb-0"><?= esc($finding['title']) ?></h2>
                            </div>
                            <?php 
                                $prioBadge = 'secondary';
                                if($finding['priority'] == 'critical') $prioBadge = 'danger';
                                if($finding['priority'] == 'high') $prioBadge = 'warning text-dark';
                            ?>
                            <span class="badge bg-<?= $prioBadge ?> fs-6 px-3 py-2">PRIORITAS: <?= strtoupper($finding['priority']) ?></span>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="small text-muted">Lokasi Bangunan</div>
                                <div class="fw-medium mb-2"><i class="bi bi-building me-1 text-primary"></i> <?= esc($finding['building_name']) ?></div>
                                <div class="text-muted small"><?= esc($finding['building_address']) ?></div>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <div class="small text-muted">Lokasi Spesifik Kerusakan</div>
                                <div class="fw-medium text-danger"><i class="bi bi-geo-alt me-1"></i> <?= esc($finding['location_description']) ?></div>
                                
                                <div class="small text-muted mt-2">Tanggal Inspeksi</div>
                                <div class="fw-medium"><?= date('d F Y', strtotime($finding['scheduled_date'])) ?></div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">Deskripsi Kerusakan</h6>
                            <div class="p-3 bg-light rounded border">
                                <?= nl2br(esc($finding['description'])) ?>
                            </div>
                        </div>

                        <?php if (!empty($finding['recommendation'])): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">Rekomendasi Perbaikan</h6>
                            <div class="p-3 bg-primary bg-opacity-10 text-primary rounded border border-primary-subtle">
                                <?= nl2br(esc($finding['recommendation'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($photos)): ?>
                        <div>
                            <h6 class="fw-bold mb-3">Dokumentasi Foto</h6>
                            <div class="row g-3">
                                <?php foreach ($photos as $p): ?>
                                    <div class="col-6 col-md-4">
                                        <a href="<?= BASE_URL . esc($p['file_path']) ?>" target="_blank">
                                            <img src="<?= BASE_URL . esc($p['file_path']) ?>" class="img-fluid rounded border shadow-sm" alt="Foto Kerusakan" style="height: 150px; width: 100%; object-fit: cover;">
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>