<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

// PROSES SIMPAN DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['building_type'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $status = $_POST['status'] ?? 'active';

    if (empty($code) || empty($name) || empty($address)) {
        setFlash('danger', 'Kode, Nama, dan Alamat wajib diisi.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO buildings (code, name, building_type, address, status, created_by) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$code, $name, $type, $address, $status, $_SESSION['user_id']]);
            
            setFlash('success', 'Data bangunan berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menyimpan data. Kode bangunan mungkin sudah digunakan.');
        }
    }
}

$pageTitle = 'Tambah Bangunan';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Tambah Bangunan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Bangunan <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control font-monospace" placeholder="Contoh: GD-001" value="<?= htmlspecialchars($_POST['code'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Bangunan</label>
                            <input type="text" name="building_type" class="form-control" placeholder="Contoh: Gedung Kantor" value="<?= htmlspecialchars($_POST['building_type'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Bangunan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama bangunan" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Jalan, Kelurahan, Kecamatan, Kota..." required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= (($_POST['status'] ?? '') === 'active') ? 'selected' : '' ?>>Aktif</option>
                            <option value="inactive" <?= (($_POST['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Bangunan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>