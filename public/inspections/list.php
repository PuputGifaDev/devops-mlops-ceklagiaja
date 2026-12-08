<?php
require_once __DIR__ . '/../../config/app.php';

$pageTitle = 'Laporan Temuan Publik';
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
            <a class="navbar-brand fw-bold text-primary" href="<?= BASE_URL ?>public/buildings/index.php">
                <i class="bi bi-building me-2"></i>CeklagiAja
            </a>
            <div class="ms-auto">
                <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-primary btn-sm px-3">Login Petugas</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Laporan Temuan Kerusakan</h2>
                <p class="text-muted mb-0">Daftar laporan kerusakan bangunan yang telah diverifikasi.</p>
            </div>
            <a href="create.php" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Buat Laporan
            </a>
        </div>

        <?php
        // Ambil data temuan yang statusnya bukan 'not_actionable' dan inspeksinya sudah disetujui
        $query = "
            SELECT f.*, b.name AS building_name, b.address AS building_address, i.inspection_number 
            FROM inspection_findings f
            JOIN inspections i ON i.id = f.inspection_id
            JOIN buildings b ON b.id = i.building_id
            WHERE i.status = 'approved'
            ORDER BY 
                CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END ASC,
                f.created_at DESC
        ";
        $stmt = $pdo->query($query);
        $findings = $stmt->fetchAll();
        ?>

        <div class="row g-4">
            <?php if (empty($findings)): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
                    <h5 class="text-muted">Saat ini tidak ada laporan temuan kerusakan.</h5>
                </div>
            <?php else: ?>
                <?php foreach ($findings as $f): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 rounded-3">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <?php 
                                        $prioBadge = 'secondary';
                                        if($f['priority'] == 'critical') $prioBadge = 'danger';
                                        if($f['priority'] == 'high') $prioBadge = 'warning text-dark';
                                    ?>
                                    <span class="badge bg-<?= $prioBadge ?>"><?= strtoupper($f['priority']) ?></span>
                                    <small class="text-muted font-monospace"><?= esc($f['inspection_number']) ?></small>
                                </div>
                                <h5 class="fw-bold mb-2"><?= esc($f['title']) ?></h5>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= esc($f['building_name']) ?>
                                </p>
                                <div class="small text-muted mb-4 line-clamp-2">
                                    <?= nl2br(esc($f['description'])) ?>
                                </div>
                                <a href="detail.php?id=<?= $f['id'] ?>" class="btn btn-outline-primary w-100">
                                    Lihat Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>