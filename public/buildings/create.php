<?php
require_once __DIR__ . '/../../config/app.php';

// Jika ingin diproteksi (hanya admin), uncomment baris di bawah ini:
// requireRole('admin');

// Ambil data untuk form (jika ada)

$pageTitle = 'Daftarkan Bangunan Baru';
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
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Katalog
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Form Pendaftaran Bangunan</h3>
                        
                        <?php displayFlash(); ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="action" value="create_public">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kode Bangunan <span class="text-danger">*</span></label>
                                    <input type="text" name="code" class="form-control" placeholder="Cth: GD-001" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipe Bangunan</label>
                                    <input type="text" name="building_type" class="form-control" placeholder="Cth: Gedung Kantor">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Bangunan <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control" rows="3" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="bi bi-send me-2"></i>Kirim Pendaftaran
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

<?php
// LOGIKA PEMROSESAN FORM (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['building_type'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($code) || empty($name) || empty($address)) {
        setFlash('danger', 'Kode, Nama, dan Alamat wajib diisi.');
        header('Location: create.php');
        exit;
    }

    try {
        // Jika publik, created_by bisa diset NULL atau ID user (jika login)
        $createdBy = currentUserId() ?: null;
        
        $stmt = $pdo->prepare("INSERT INTO buildings (code, name, building_type, address, created_by, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->execute([$code, $name, $type, $address, $createdBy]);
        
        setFlash('success', 'Bangunan berhasil didaftarkan.');
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal mendaftar. Kode bangunan mungkin sudah digunakan.');
        header('Location: create.php');
        exit;
    }
}
?>