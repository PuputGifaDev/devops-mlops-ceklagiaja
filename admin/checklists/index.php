<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$pageTitle = 'Master Item Checklist Pemeriksaan';
include __DIR__ . '/../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$categoryFilter = (int)($_GET['category_id'] ?? 0);

$query = "
    SELECT c.*, k.name AS category_name 
    FROM checklist_items c
    JOIN inspection_categories k ON k.id = c.category_id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $query .= " AND (c.item_name LIKE :search OR c.description LIKE :search)";
    $params['search'] = "%$search%";
}

if ($categoryFilter > 0) {
    $query .= " AND c.category_id = :cat_id";
    $params['cat_id'] = $categoryFilter;
}

$query .= " ORDER BY k.sort_order ASC, c.sort_order ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$checklists = $stmt->fetchAll();

// Ambil kategori untuk filter dropdown
$categories = $pdo->query("SELECT id, name FROM inspection_categories WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Item Parameter Checklist</h4>
        <p class="text-muted small mb-0">Kelola butir-butir pertanyaan dan kriteria evaluasi fisik gedung.</p>
    </div>
    <a href="create.php" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Item Baru
    </a>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nama item atau deskripsi..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select bg-light">
                    <option value="">Semua Kategori Elemen</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryFilter === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $categoryFilter > 0): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
        <h5 class="mb-0 fw-semibold text-dark">Daftar Item Checklist</h5>
        <span class="badge bg-light text-muted border"><?= count($checklists) ?> Butir Pemeriksaan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kategori</th>
                        <th>Nama Item Pemeriksaan</th>
                        <th>Instruksi / Penjelasan</th>
                        <th class="text-center">Wajib Catatan</th>
                        <th class="text-center">Wajib Foto</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($checklists)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-list-check fs-1 d-block mb-3 opacity-50"></i>
                                Belum ada item checklist yang cocok dengan filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($checklists as $c): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle fw-semibold">
                                    <?= htmlspecialchars($c['category_name']) ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark fs-6"><?= htmlspecialchars($c['item_name']) ?></td>
                            <td class="text-muted small text-truncate" style="max-width: 250px;">
                                <?= htmlspecialchars($c['description'] ?: '-') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($c['requires_note']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><i class="bi bi-check-lg me-1"></i>Ya</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Opsional</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($c['requires_photo']): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle"><i class="bi bi-camera me-1"></i>Ya</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Opsional</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['is_active']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Item">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
