<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// PROSES UPDATE DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $is_active = (int) ($_POST['is_active'] ?? 1);

    if (empty($name)) {
        setFlash('danger', 'Nama kategori wajib diisi.');
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE inspection_categories SET name = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $desc, $sort, $is_active, $id]);
            setFlash('success', 'Kategori berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal memperbarui kategori.');
        }
    }
}

// AMBIL DATA UNTUK DITAMPILKAN DI FORM
$stmt = $pdo->prepare("SELECT * FROM inspection_categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    echo "<div class='alert alert-danger'>Data kategori tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageTitle = 'Edit Kategori';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Edit Kategori</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $category['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? $category['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Urutan Tampil (Sort Order)</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($_POST['sort_order'] ?? $category['sort_order']) ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <?php $statusVal = $_POST['is_active'] ?? $category['is_active']; ?>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= $statusVal == 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= $statusVal == 0 ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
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