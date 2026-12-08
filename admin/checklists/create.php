<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

// Ambil daftar kategori untuk dropdown
$categories = $pdo->query("SELECT id, name FROM inspection_categories WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

// PROSES SIMPAN DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $item_name = trim($_POST['item_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requires_note = isset($_POST['requires_note']) ? 1 : 0;
    $requires_photo = isset($_POST['requires_photo']) ? 1 : 0;
    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    if (empty($item_name) || $category_id === 0) {
        setFlash('danger', 'Kategori dan Nama Item wajib diisi.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO checklist_items (category_id, item_name, description, requires_note, requires_photo, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$category_id, $item_name, $description, $requires_note, $requires_photo, $sort_order]);
            setFlash('success', 'Item checklist berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menambah checklist: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Tambah Item Checklist';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Tambah Checklist</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori Pemeriksaan <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Item Pemeriksaan <span class="text-danger">*</span></label>
                        <input type="text" name="item_name" class="form-control" placeholder="Contoh: Kondisi kolom struktur lantai 1" value="<?= htmlspecialchars($_POST['item_name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi / Instruksi Tambahan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Petunjuk cara memeriksa item ini..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($_POST['sort_order'] ?? '0') ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Persyaratan</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="requires_note" id="req_note" value="1" <?= isset($_POST['requires_note']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="req_note">Wajib isi catatan</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="requires_photo" id="req_photo" value="1" <?= isset($_POST['requires_photo']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="req_photo">Wajib unggah foto</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4">
                        <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Checklist</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>