<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// PROSES UPDATE DATA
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
            $stmt = $pdo->prepare("UPDATE buildings SET code = ?, name = ?, building_type = ?, address = ?, status = ? WHERE id = ?");
            $stmt->execute([$code, $name, $type, $address, $status, $id]);
            
            setFlash('success', 'Data bangunan berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal memperbarui data. Kode bangunan mungkin sudah digunakan.');
        }
    }
}

// AMBIL DATA UNTUK FORM
$stmt = $pdo->prepare("SELECT * FROM buildings WHERE id = ?");
$stmt->execute([$id]);
$building = $stmt->fetch();

if (!$building) {
    echo "<div class='alert alert-danger'>Data bangunan tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageTitle = 'Edit Bangunan';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Edit Bangunan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Bangunan <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control font-monospace" value="<?= htmlspecialchars($_POST['code'] ?? $building['code']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Bangunan</label>
                            <input type="text" name="building_type" class="form-control" value="<?= htmlspecialchars($_POST['building_type'] ?? $building['building_type']) ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Bangunan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $building['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" required><?= htmlspecialchars($_POST['address'] ?? $building['address']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <?php $statusVal = $_POST['status'] ?? $building['status']; ?>
                        <select name="status" class="form-select">
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>