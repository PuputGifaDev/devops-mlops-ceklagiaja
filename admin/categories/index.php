<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$pageTitle = 'Master Kategori Pemeriksaan';
include __DIR__ . '/../../includes/header.php';

$stmt = $pdo->query("
    SELECT c.*, 
           (SELECT COUNT(*) FROM checklist_items WHERE category_id = c.id) as item_count
    FROM inspection_categories c 
    ORDER BY c.sort_order ASC
");
$categories = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kategori Pemeriksaan Bangunan</h4>
        <p class="text-muted small mb-0">Kelola rumpun elemen inspeksi (Struktur, Dinding, Atap, Sanitasi, Proteksi Kebakaran, dll).</p>
    </div>
    <a href="create.php" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
        <h5 class="mb-0 fw-semibold text-dark">Daftar Kategori Aktif</h5>
        <span class="badge bg-light text-muted border"><?= count($categories) ?> Kategori Terdaftar</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-center" style="width: 80px;">No / Urutan</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi Cakupan</th>
                        <th class="text-center">Jumlah Item Checklist</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-3 opacity-50"></i>
                                Belum ada data kategori checklist.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $c): ?>
                        <tr>
                            <td class="ps-4 text-center">
                                <span class="badge bg-dark rounded-circle" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                    <?= htmlspecialchars($c['sort_order']) ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark fs-6"><?= htmlspecialchars($c['name']) ?></td>
                            <td class="text-muted small text-truncate" style="max-width: 300px;">
                                <?= htmlspecialchars($c['description'] ?: '-') ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-1">
                                    <i class="bi bi-list-check me-1"></i><?= $c['item_count'] ?> Item
                                </span>
                            </td>
                            <td>
                                <?php if ($c['is_active']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Kategori">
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
