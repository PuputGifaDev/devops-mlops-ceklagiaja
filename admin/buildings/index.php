<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$pageTitle = 'Master Data Bangunan';
include __DIR__ . '/../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$typeFilter = $_GET['type'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$query = "
    SELECT b.*,
           (SELECT COUNT(*) FROM inspections WHERE building_id = b.id) as inspection_count,
           (SELECT COUNT(*) FROM inspections WHERE building_id = b.id AND status = 'approved') as approved_inspection_count
    FROM buildings b
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $query .= " AND (b.code LIKE :search OR b.name LIKE :search OR b.address LIKE :search)";
    $params['search'] = "%$search%";
}

if ($typeFilter !== '') {
    $query .= " AND b.building_type = :type";
    $params['type'] = $typeFilter;
}

if ($statusFilter !== '') {
    $query .= " AND b.status = :status";
    $params['status'] = $statusFilter;
}

$query .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$buildings = $stmt->fetchAll();

// Tipe bangunan unik untuk filter
$buildingTypes = $pdo->query("SELECT DISTINCT building_type FROM buildings WHERE building_type IS NOT NULL AND building_type != '' ORDER BY building_type ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Bangunan Terdaftar</h4>
        <p class="text-muted small mb-0">Kelola inventaris properti, gedung perkantoran, dan fasilitas umum yang diinspeksi.</p>
    </div>
    <a href="create.php" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Bangunan Baru
    </a>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nama, kode, atau alamat bangunan..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select bg-light">
                    <option value="">Semua Tipe Bangunan</option>
                    <?php foreach ($buildingTypes as $bt): ?>
                        <option value="<?= esc($bt) ?>" <?= $typeFilter === $bt ? 'selected' : '' ?>><?= esc($bt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select bg-light">
                    <option value="">Semua Status</option>
                    <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $typeFilter !== '' || $statusFilter !== ''): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
        <h5 class="mb-0 fw-semibold text-dark">Daftar Bangunan</h5>
        <span class="badge bg-light text-muted border"><?= count($buildings) ?> Bangunan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode & Nama Bangunan</th>
                        <th>Tipe Bangunan</th>
                        <th>Alamat Lengkap</th>
                        <th>Riwayat Inspeksi</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($buildings)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-building-x fs-1 d-block mb-3 opacity-50"></i>
                                Belum ada data bangunan yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($buildings as $b): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="font-monospace text-primary fw-bold small mb-1"><?= htmlspecialchars($b['code'] ?? '-') ?></div>
                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($b['name'] ?? 'Tanpa Nama') ?></div>
                                <small class="text-muted"><?= $b['floors'] ? $b['floors'] . ' Lantai • ' : '' ?><?= $b['area_m2'] ? number_format($b['area_m2'], 0, ',', '.') . ' m²' : '' ?></small>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                                    <?= htmlspecialchars($b['building_type'] ?? 'Umum') ?>
                                </span>
                            </td>
                            <td>
                                <div class="text-truncate small text-secondary" style="max-width: 260px;">
                                    <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars($b['address'] ?? '-') ?>
                                </div>
                                <small class="text-muted"><?= esc($b['city'] ?: '') ?><?= $b['province'] ? ', ' . esc($b['province']) : '' ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-clipboard-check text-primary me-1"></i><?= $b['inspection_count'] ?> Total
                                </span>
                                <?php if ($b['approved_inspection_count'] > 0): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                        <?= $b['approved_inspection_count'] ?> Disetujui
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (($b['status'] ?? '') === 'active'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="show.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail Bangunan">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="edit.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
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
