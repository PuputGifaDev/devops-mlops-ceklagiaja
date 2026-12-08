<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// Ambil data bangunan
$stmt = $pdo->prepare("SELECT * FROM buildings WHERE id = ?");
$stmt->execute([$id]);
$building = $stmt->fetch();

if (!$building) {
    echo "<div class='alert alert-danger'>Data bangunan tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Ambil riwayat inspeksi untuk bangunan ini
$stmtInspections = $pdo->prepare("
    SELECT i.*, u.name AS inspector_name 
    FROM inspections i 
    JOIN users u ON u.id = i.assigned_user_id 
    WHERE i.building_id = ? 
    ORDER BY i.scheduled_date DESC
");
$stmtInspections->execute([$id]);
$inspections = $stmtInspections->fetchAll();

// Ambil temuan kerusakan di bangunan ini
$stmtFindings = $pdo->prepare("
    SELECT f.*, i.inspection_number 
    FROM inspection_findings f 
    JOIN inspections i ON i.id = f.inspection_id 
    WHERE i.building_id = ? 
    ORDER BY f.created_at DESC
");
$stmtFindings->execute([$id]);
$findings = $stmtFindings->fetchAll();

$pageTitle = 'Profil Bangunan: ' . $building['name'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <a href="index.php" class="btn btn-light border btn-sm mb-1"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Bangunan</a>
        <h4 class="fw-bold mb-0"><?= htmlspecialchars($building['name']) ?></h4>
        <small class="text-muted">Kode: <span class="font-monospace fw-bold text-primary"><?= htmlspecialchars($building['code']) ?></span></small>
    </div>
    <div class="d-flex gap-2">
        <a href="edit.php?id=<?= $building['id'] ?>" class="btn btn-outline-primary shadow-sm">
            <i class="bi bi-pencil me-1"></i> Edit Bangunan
        </a>
        <a href="<?= BASE_URL ?>admin/inspections/create.php?building_id=<?= $building['id'] ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-calendar-plus me-1"></i> Buat Jadwal Inspeksi
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Informasi Detail Bangunan -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Spesifikasi Bangunan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-building fs-1"></i>
                    </div>
                    <div>
                        <span class="badge bg-<?= $building['status'] === 'active' ? 'success' : 'secondary' ?> mb-1">
                            <?= strtoupper($building['status']) ?>
                        </span>
                        <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($building['name']) ?></h5>
                        <small class="text-muted"><?= htmlspecialchars($building['building_type'] ?: 'Umum') ?></small>
                    </div>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Alamat Lengkap</span>
                        <span class="fw-medium text-end text-dark small" style="max-width: 60%;"><?= nl2br(htmlspecialchars($building['address'])) ?></span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Kota / Wilayah</span>
                        <span class="fw-medium text-dark small"><?= htmlspecialchars($building['city'] ?: '-') ?>, <?= htmlspecialchars($building['province'] ?: '-') ?></span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Jumlah Lantai</span>
                        <span class="fw-medium text-dark"><?= $building['floors'] ? $building['floors'] . ' Lantai' : '-' ?></span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Tahun Dibangun</span>
                        <span class="fw-medium text-dark"><?= htmlspecialchars($building['construction_year'] ?: '-') ?></span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Luas Total Bangunan</span>
                        <span class="fw-medium text-dark"><?= $building['area_m2'] ? number_format($building['area_m2'], 2, ',', '.') . ' m²' : '-' ?></span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted small">Koordinat GPS</span>
                        <span class="font-monospace small"><?= $building['latitude'] ? $building['latitude'] . ', ' . $building['longitude'] : 'Belum diatur' ?></span>
                    </li>
                </ul>

                <?php if ($building['description']): ?>
                    <div class="mt-3 pt-3 border-top">
                        <div class="small text-muted mb-1 fw-semibold">Deskripsi Tambahan</div>
                        <p class="small text-secondary mb-0"><?= nl2br(htmlspecialchars($building['description'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Riwayat Inspeksi & Temuan -->
    <div class="col-lg-7">
        <!-- Riwayat Inspeksi -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pemeriksaan (<?= count($inspections) ?>)</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($inspections)): ?>
                    <div class="text-center py-4 text-muted small">Belum ada riwayat inspeksi untuk gedung ini.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. Inspeksi</th>
                                    <th>Tanggal</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inspections as $ins): ?>
                                <tr>
                                    <td class="ps-3 font-monospace small fw-bold text-primary"><?= esc($ins['inspection_number']) ?></td>
                                    <td class="small"><?= date('d M Y', strtotime($ins['scheduled_date'])) ?></td>
                                    <td class="small"><?= esc($ins['inspector_name']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $ins['status'] === 'approved' ? 'success' : ($ins['status'] === 'pending_review' ? 'warning text-dark' : 'secondary') ?>">
                                            <?= strtoupper($ins['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="<?= BASE_URL ?>admin/inspections/show.php?id=<?= $ins['id'] ?>" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Temuan Kerusakan di Gedung Ini -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Temuan Kerusakan Terkait (<?= count($findings) ?>)</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($findings)): ?>
                    <div class="text-center py-4 text-muted small">Tidak ada temuan kerusakan yang tercatat di bangunan ini.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Prioritas</th>
                                    <th>Temuan</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($findings as $f): ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-<?= $f['priority'] === 'critical' ? 'danger' : ($f['priority'] === 'high' ? 'warning text-dark' : 'info text-dark') ?>">
                                            <?= strtoupper($f['priority']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small text-dark"><?= esc($f['title']) ?></div>
                                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($f['location_description']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border small"><?= strtoupper(str_replace('_', ' ', $f['follow_up_status'])) ?></span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="<?= BASE_URL ?>admin/findings/show.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
