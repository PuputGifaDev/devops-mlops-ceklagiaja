<?php
require_once __DIR__ . '/../../config/app.php';

$pageTitle = 'Cetak Laporan Publik';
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-file-earmark-text fs-1"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-2">Cari Laporan Inspeksi</h3>
                        <p class="text-muted mb-4">Pilih bangunan di bawah ini untuk melihat dan mencetak laporan inspeksi yang telah disetujui.</p>

                        <form method="GET" action="print.php" target="_blank" class="text-start">
                            <div class="mb-4">
                                <label class="form-label">Pilih Bangunan <span class="text-danger">*</span></label>
                                <select name="building_id" class="form-select form-select-lg" required>
                                    <option value="">-- Pilih Bangunan --</option>
                                    <?php 
                                        // Ambil bangunan yang memiliki minimal 1 inspeksi approved
                                        $query = "
                                            SELECT DISTINCT b.id, b.name, b.code 
                                            FROM buildings b
                                            JOIN inspections i ON i.building_id = b.id
                                            WHERE i.status = 'approved' AND b.status = 'active'
                                            ORDER BY b.name ASC
                                        ";
                                        $buildings = $pdo->query($query)->fetchAll();
                                        
                                        if (empty($buildings)) {
                                            echo "<option value='' disabled>Belum ada laporan yang disetujui.</option>";
                                        } else {
                                            foreach ($buildings as $b) {
                                                echo "<option value='{$b['id']}'>[{$b['code']}] {$b['name']}</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold" <?= empty($buildings) ? 'disabled' : '' ?>>
                                <i class="bi bi-printer me-2"></i>Generate & Cetak Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>