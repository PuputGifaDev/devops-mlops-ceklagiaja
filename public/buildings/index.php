<?php
require_once __DIR__ . '/../../config/app.php';

$pageTitle = 'Katalog & Portal Informasi Bangunan';

$search = trim($_GET['search'] ?? '');
$typeFilter = $_GET['type'] ?? '';

// Hitung statistik untuk banner
$totalBuildingsCount = (int)$pdo->query("SELECT COUNT(*) FROM buildings WHERE status = 'active'")->fetchColumn();
$totalApprovedInspections = (int)$pdo->query("SELECT COUNT(*) FROM inspections WHERE status = 'approved'")->fetchColumn();
$totalInspectors = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND is_active = 1")->fetchColumn();

// Query bangunan dengan status inspeksi terkini
$query = "
    SELECT b.*,
           (SELECT COUNT(*) FROM inspections WHERE building_id = b.id AND status = 'approved') as approved_count,
           (SELECT MAX(approved_at) FROM inspections WHERE building_id = b.id AND status = 'approved') as last_approved_at
    FROM buildings b
    WHERE b.status = 'active'
";
$params = [];

if ($search !== '') {
    $query .= " AND (b.name LIKE :search OR b.address LIKE :search OR b.code LIKE :search)";
    $params['search'] = "%$search%";
}

if ($typeFilter !== '') {
    $query .= " AND b.building_type = :type";
    $params['type'] = $typeFilter;
}

$query .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$buildings = $stmt->fetchAll();

// Tipe bangunan unik untuk filter tabs
$types = $pdo->query("SELECT DISTINCT building_type FROM buildings WHERE building_type IS NOT NULL AND status = 'active' ORDER BY building_type ASC")->fetchAll(PDO::FETCH_COLUMN);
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
    <style>
        .hero-banner {
            background: radial-gradient(circle at 20% 30%, #1e3a8a 0%, #0f172a 100%);
            color: #ffffff;
            padding: 5rem 0 4rem;
            position: relative;
            overflow: hidden;
        }
        .hero-banner::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: #f8fafc;
            border-radius: 30px 30px 0 0;
        }
        .stat-card-public {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            transition: transform 0.25s ease;
        }
        .stat-card-public:hover {
            transform: translateY(-4px);
        }
        .building-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .building-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }
        .filter-pill {
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.2s;
        }
    </style>
</head>
<body class="bg-body-tertiary">

    <!-- Navbar Utama Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3" style="background-color: #0f172a !important;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>">
                <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px;">
                    <i class="bi bi-building"></i>
                </span>
                <span>CeklagiAja</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPublic">
                <ul class="navbar-nav ms-auto align-items-center gap-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium" href="<?= BASE_URL ?>public/buildings/index.php">Katalog Bangunan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= BASE_URL ?>public/reports/generate.php">Cari Laporan Publik</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?= BASE_URL ?><?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php' ?>" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Saya
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-light btn-sm px-3 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas / Admin
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Header -->
    <div class="hero-banner">
        <div class="container text-center position-relative" style="z-index: 2;">
            <span class="badge bg-primary bg-opacity-25 text-white border border-primary border-opacity-50 px-3 py-2 rounded-pill mb-3">
                <i class="bi bi-shield-check me-1"></i> Sistem Audit & Inspeksi Kelaikan Bangunan
            </span>
            <h1 class="display-5 fw-bold mb-3">Portal Transparansi Kelaikan Bangunan</h1>
            <p class="lead text-white-50 mx-auto mb-4" style="max-width: 650px;">
                Cari data bangunan terdaftar, pantau hasil pemeriksaan berkala struktur, instalasi keselamatan, dan status sertifikasi kelaikan fungsi gedung.
            </p>
            
            <!-- Form Pencarian Langsung -->
            <form class="d-flex justify-content-center" method="GET">
                <div class="input-group input-group-lg shadow-lg" style="max-width: 600px; border-radius: 12px; overflow: hidden;">
                    <span class="input-group-text bg-white border-0 ps-4"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0 ps-2" placeholder="Ketik nama gedung, kode, atau alamat..." value="<?= esc($search) ?>">
                    <button class="btn btn-primary px-4 fw-bold" type="submit">Cari Gedung</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik Ringkas Publik -->
    <div class="container" style="margin-top: -30px; position: relative; z-index: 3;">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card-public d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-building fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-dark"><?= $totalBuildingsCount ?> Properti</div>
                        <small class="text-muted">Bangunan Aktif Terdaftar</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-public d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-patch-check-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-success"><?= $totalApprovedInspections ?> Laporan</div>
                        <small class="text-muted">Inspeksi Terverifikasi Resmi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-public d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-check-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-dark"><?= $totalInspectors ?> Petugas</div>
                        <small class="text-muted">Inspektur Lapangan Bersertifikat</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Katalog Bangunan -->
    <div class="container my-5">
        <!-- Filter Tabs -->
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="small text-muted fw-bold text-uppercase me-2">Kategori:</span>
                <a href="index.php" class="filter-pill <?= empty($typeFilter) ? 'bg-primary text-white shadow-sm' : 'bg-white text-secondary border' ?>">Semua (<?= $totalBuildingsCount ?>)</a>
                <?php foreach ($types as $t): ?>
                    <a href="index.php?type=<?= urlencode($t) ?>" class="filter-pill <?= $typeFilter === $t ? 'bg-primary text-white shadow-sm' : 'bg-white text-secondary border' ?>">
                        <?= esc($t) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($search) || !empty($typeFilter)): ?>
                <a href="index.php" class="small text-danger text-decoration-none fw-semibold">
                    <i class="bi bi-x-circle me-1"></i> Reset Pencarian
                </a>
            <?php endif; ?>
        </div>

        <!-- Grid Bangunan -->
        <div class="row g-4">
            <?php if (empty($buildings)): ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 border shadow-sm">
                        <i class="bi bi-building-x fs-1 text-muted d-block mb-3 opacity-50"></i>
                        <h4 class="fw-bold text-dark">Tidak Ada Bangunan Ditemukan</h4>
                        <p class="text-muted small mb-3">Tidak ada data bangunan yang sesuai dengan kriteria pencarian "<?= esc($search ?: $typeFilter) ?>".</p>
                        <a href="index.php" class="btn btn-outline-primary btn-sm">Lihat Semua Bangunan</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($buildings as $b): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="building-card h-100 d-flex flex-column shadow-sm">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-1 fw-semibold">
                                        <?= esc($b['building_type'] ?: 'Umum') ?>
                                    </span>
                                    <span class="font-monospace text-muted small fw-bold"><?= esc($b['code']) ?></span>
                                </div>
                                <h5 class="fw-bold text-dark mb-2"><?= esc($b['name']) ?></h5>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($b['address']) ?>, <?= esc($b['city'] ?: 'Semarang') ?>
                                </p>

                                <div class="row g-2 pt-3 border-top mb-4 small text-muted">
                                    <div class="col-6">
                                        <i class="bi bi-layers text-primary me-1"></i><?= $b['floors'] ? $b['floors'] . ' Lantai' : 'Bertingkat' ?>
                                    </div>
                                    <div class="col-6 text-end">
                                        <i class="bi bi-aspect-ratio text-primary me-1"></i><?= $b['area_m2'] ? number_format($b['area_m2'], 0, ',', '.') . ' m²' : '-' ?>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <?php if ($b['approved_count'] > 0): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle small">
                                            <i class="bi bi-check-circle me-1"></i>Terverifikasi Layak
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle small">
                                            <i class="bi bi-clock me-1"></i>Dalam Pemantauan
                                        </span>
                                    <?php endif; ?>
                                    <small class="text-muted"><?= $b['construction_year'] ? 'Tahun ' . $b['construction_year'] : '' ?></small>
                                </div>

                                <a href="detail.php?id=<?= $b['id'] ?>" class="btn btn-outline-primary w-100 fw-semibold mt-auto">
                                    Lihat Profil & Riwayat <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Publik -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5" style="background-color: #0f172a !important;">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="bg-primary text-white rounded-3 p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-building"></i>
                        </span>
                        <h5 class="fw-bold mb-0 text-white">CeklagiAja</h5>
                    </div>
                    <p class="text-white-50 small pe-md-4">
                        Aplikasi Sistem Informasi Inspeksi dan Audit Kelaikan Bangunan Gedung berbasis PHP Native dan MySQL. Menggantikan proses pencatatan fisik dengan sistem digital terpusat, transparan, dan terukur.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-white mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2 mb-0">
                        <li><a href="index.php" class="text-white-50 text-decoration-none hover-white">Katalog Gedung</a></li>
                        <li><a href="<?= BASE_URL ?>public/reports/generate.php" class="text-white-50 text-decoration-none">Cari Laporan Kelaikan</a></li>
                        <li><a href="<?= BASE_URL ?>login.php" class="text-white-50 text-decoration-none">Login Petugas & Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-white mb-3">Tim Pengembang</h6>
                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-1 mb-0">
                        <li>Dwi Gifa Sefani Putri (23.01.53.0005)</li>
                        <li>Layra Amarsha (23.01.53.0007)</li>
                        <li>Agung Rifandi (23.01.53.0015)</li>
                        <li>Memasya Elsha Julidda (23.01.53.0018)</li>
                    </ul>
                    <small class="text-primary d-block mt-2">Universitas Stikubank (UNISBANK) Semarang</small>
                </div>
            </div>
            <div class="pt-3 border-top border-secondary border-opacity-25 text-center text-white-50 small">
                &copy; <?= date('Y') ?> <?= APP_NAME ?>. Hak Cipta Dilindungi Undang-Undang.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
