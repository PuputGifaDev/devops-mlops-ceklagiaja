<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// Ambil daftar kategori untuk dropdown
$categories = $pdo->query("SELECT id, name FROM inspection_categories WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

// PROSES UPDATE DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $item_name = trim($_POST['item_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requires_note = isset($_POST['requires_note']) ? 1 : 0;
    $requires_photo = isset($_POST['requires_photo']) ? 1 : 0;
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $is_active = (int) ($_POST['is_active'] ?? 1);

    if (empty($item_name) || $category_id === 0) {
        setFlash('danger', 'Kategori dan Nama Item wajib diisi.');
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE checklist_items SET category_id = ?, item_name = ?, description = ?, requires_note = ?, requires_photo = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$category_id, $item_name, $description, $requires_note, $requires_photo, $sort_order, $is_active, $id]);
            setFlash('success', 'Item checklist berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal memperbarui checklist.');
        }
    }
}

// AMBIL DATA UNTUK DITAMPILKAN DI FORM
$stmt = $pdo->prepare("SELECT * FROM checklist_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo "<div class='alert alert-danger'>Data checklist tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageTitle = 'Edit Item Checklist';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Edit Checklist</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori Pemeriksaan <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <?php $selectedCat = $_POST['category_id'] ?? $item['category_id']; ?>
                                <option value="<?= $cat['id'] ?>" <?= $selectedCat == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Item Pemeriksaan <span class="text-danger">*</span></label>
                        <input type="text" name="item_name" class="form-control" value="<?= htmlspecialchars($_POST['item_name'] ?? $item['item_name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi / Instruksi Tambahan</label>
                        <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($_POST['description'] ?? $item['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($_POST['sort_order'] ?? $item['sort_order']) ?>" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <?php $statusVal = $_POST['is_active'] ?? $item['is_active']; ?>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= $statusVal == 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= $statusVal == 0 ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-block">Persyaratan</label>
                            <?php 
                                $reqNote = isset($_POST['requires_note']) ? true : ($_SERVER['REQUEST_METHOD'] === 'POST' ? false : (bool)$item['requires_note']); 
                                $reqPhoto = isset($_POST['requires_photo']) ? true : ($_SERVER['REQUEST_METHOD'] === 'POST' ? false : (bool)$item['requires_photo']); 
                            ?>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" name="requires_note" id="edit_req_note" value="1" <?= $reqNote ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="edit_req_note">Wajib Catatan</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="requires_photo" id="edit_req_photo" value="1" <?= $reqPhoto ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="edit_req_photo">Wajib Foto</label>
                            </div>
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