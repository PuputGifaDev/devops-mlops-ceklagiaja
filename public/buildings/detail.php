<?php
require_once __DIR__ . '/../../config/app.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM buildings WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$building = $stmt->fetch();

if (!$building) {
    die('Data bangunan tidak ditemukan atau sudah tidak aktif.');
}

// Ambil riwayat inspeksi yang sudah disetujui (Approved)
$stmtInsp = $pdo->prepare("
    SELECT i.*, u.name AS inspector_name
    FROM inspections i
    JOIN users u ON u.id = i.assigned_user_id
    WHERE i.building_id = ? AND i.status = 'approved'
    ORDER BY i.approved_at DESC
");
$stmtInsp->execute([$id]);
$inspections = $stmtInsp->fetchAll();

$pageTitle = 'Detail Bangunan: ' . $building['name'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($building['name']) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">
</head>
<body class="bg-body-tertiary">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark public-navbar py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>public/buildings/index.php">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog Bangunan
            </a>
            <div class="ms-auto">
                <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Profil Bangunan -->
            <div class="col-lg-8">
                <div class="card building-detail-card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 fw-semibold">
                            <?= esc($building['building_type'] ?: 'Umum') ?>
                        </span>
                        <span class="font-monospace text-muted fw-bold">[<?= esc($building['code']) ?>]</span>
                    </div>

                    <h2 class="fw-bold text-dark mb-2"><?= esc($building['name']) ?></h2>
                    <p class="building-detail-address text-secondary fs-6 mb-4">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i><?= nl2br(esc($building['address'])) ?>, <?= esc($building['city'] ?: 'Semarang') ?>, <?= esc($building['province'] ?: 'Jawa Tengah') ?>
                    </p>

                    <hr class="my-4">

                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-buildings text-primary me-2"></i>Spesifikasi Teknis Gedung</h5>
                    <div class="building-spec-grid row g-3 mb-4">
                        <div class="col-sm-6 col-md-3">
                            <div class="building-spec-item p-3 rounded-3">
                                <small class="text-muted d-block mb-1">Jumlah Lantai</small>
                                <span class="building-spec-value fs-5 fw-bold text-dark"><?= $building['floors'] ? esc($building['floors']) . ' Lantai' : '-' ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="building-spec-item p-3 rounded-3">
                                <small class="text-muted d-block mb-1">Luas Area</small>
                                <span class="building-spec-value fs-5 fw-bold text-dark"><?= $building['area_m2'] ? number_format($building['area_m2'], 0, ',', '.') . ' m²' : '-' ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="building-spec-item p-3 rounded-3">
                                <small class="text-muted d-block mb-1">Tahun Dibangun</small>
                                <span class="building-spec-value fs-5 fw-bold text-dark"><?= esc($building['construction_year'] ?: '-') ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="building-spec-item p-3 rounded-3">
                                <small class="text-muted d-block mb-1">Status Kelaikan</small>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle fs-6">Aktif Terdaftar</span>
                            </div>
                        </div>
                    </div>

                    <?php if ($building['description']): ?>
                        <h6 class="fw-bold text-dark mb-2">Deskripsi & Peruntukan Gedung:</h6>
                        <p class="building-description text-secondary small"><?= nl2br(esc($building['description'])) ?></p>
                    <?php endif; ?>

                    <?php if ($building['latitude'] && $building['longitude']): ?>
                        <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2">
                            <i class="bi bi-pin-map-fill text-danger fs-5"></i>
                            <span class="small text-muted">Koordinat Titik Lokasi: <b><?= esc($building['latitude']) ?>, <?= esc($building['longitude']) ?></b></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Riwayat Laporan Kelaikan Resmi -->
            <div class="col-lg-4">
                <div class="building-history-card card border-0 shadow-sm rounded-4 bg-white h-100">
                    <div class="card-header bg-white py-3 border-bottom rounded-top-4">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-check text-success me-2"></i>Riwayat Sertifikasi Inspeksi</h6>
                    </div>
                    <div class="card-body p-3">
                        <?php if (empty($inspections)): ?>
                            <div class="text-center py-5 text-muted small">
                                <i class="bi bi-clock-history fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada laporan inspeksi yang berstatus disetujui untuk bangunan ini.
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($inspections as $ins): ?>
                                    <div class="inspection-history-item p-3 rounded-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle small">
                                                <i class="bi bi-patch-check-fill me-1"></i>DISETUJUI
                                            </span>
                                            <small class="text-muted"><?= date('d M Y', strtotime($ins['approved_at'])) ?></small>
                                        </div>
                                        <div class="font-monospace small fw-bold text-primary mb-1"><?= esc($ins['inspection_number']) ?></div>
                                        <div class="small fw-semibold text-dark mb-1"><?= esc($ins['title'] ?: 'Inspeksi Kelaikan Rutin') ?></div>
                                        <div class="small text-muted mb-3"><i class="bi bi-person-badge me-1"></i><?= esc($ins['inspector_name']) ?></div>
                                        <a href="<?= BASE_URL ?>public/reports/print.php?id=<?= $ins['id'] ?>" target="_blank" class="btn btn-primary btn-sm w-100 fw-semibold">
                                            <i class="bi bi-printer me-1"></i> Lihat & Cetak Laporan
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="public-footer bg-dark text-white py-4 mt-5 text-center text-white-50 small">
        <div class="container">
            &copy; <?= date('Y') ?> <?= APP_NAME ?>. Sistem Informasi Inspeksi Bangunan.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
