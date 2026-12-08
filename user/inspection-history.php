<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$pageTitle = 'Riwayat Kerja Inspeksi';
include __DIR__ . '/../includes/header.php';

$userId = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$query = "
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.building_type, b.address AS building_address
    FROM inspections i
    JOIN buildings b ON b.id = i.building_id
    WHERE i.assigned_user_id = ?
";
$params = [$userId];

if ($search !== '') {
    $query .= " AND (i.inspection_number LIKE ? OR b.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($statusFilter !== '') {
    $query .= " AND i.status = ?";
    $params[] = $statusFilter;
}

$query .= " ORDER BY i.scheduled_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$history = $stmt->fetchAll();

// Statistik ringkas petugas
$stmtStats = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count,
        SUM(CASE WHEN status = 'pending_review' THEN 1 ELSE 0 END) as review_count,
        SUM(CASE WHEN status = 'revision' THEN 1 ELSE 0 END) as revision_count
    FROM inspections 
    WHERE assigned_user_id = ?
");
$stmtStats->execute([$userId]);
$stats = $stmtStats->fetch();
?>

<!-- Ringkasan Statistik Petugas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Tugas</div>
                        <div class="fs-3 fw-bold text-dark"><?= (int)($stats['total'] ?? 0) ?></div>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-folder2 fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Disetujui (Approved)</div>
                        <div class="fs-3 fw-bold text-success"><?= (int)($stats['approved_count'] ?? 0) ?></div>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Menunggu Review</div>
                        <div class="fs-3 fw-bold text-warning"><?= (int)($stats['review_count'] ?? 0) ?></div>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Perlu Revisi</div>
                        <div class="fs-3 fw-bold text-danger"><?= (int)($stats['revision_count'] ?? 0) ?></div>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter dan Pencarian -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nomor inspeksi atau nama bangunan..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select bg-light">
                    <option value="">Semua Status</option>
                    <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Disetujui (Approved)</option>
                    <option value="pending_review" <?= $statusFilter === 'pending_review' ? 'selected' : '' ?>>Menunggu Review</option>
                    <option value="revision" <?= $statusFilter === 'revision' ? 'selected' : '' ?>>Perlu Revisi</option>
                    <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>Sedang Dikerjakan</option>
                    <option value="scheduled" <?= $statusFilter === 'scheduled' ? 'selected' : '' ?>>Terjadwal</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                <?php if ($search !== '' || $statusFilter !== ''): ?>
                    <a href="inspection-history.php" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Riwayat -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Daftar Seluruh Riwayat Inspeksi</h5>
        <span class="badge bg-light text-dark border"><?= count($history) ?> data ditemukan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Inspeksi</th>
                        <th>Bangunan & Lokasi</th>
                        <th>Tanggal Terjadwal</th>
                        <th>Status</th>
                        <th>Catatan Petugas</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-1 d-block mb-3 opacity-50"></i>
                                Belum ada riwayat inspeksi yang sesuai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($history as $h): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="font-monospace small fw-bold text-primary bg-primary bg-opacity-10 px-2 py-1 rounded">
                                    <?= htmlspecialchars($h['inspection_number']) ?>
                                </span>
                                <div class="text-muted small mt-1"><?= htmlspecialchars($h['title'] ?: 'Inspeksi Berkala') ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($h['building_name']) ?></div>
                                <div class="text-muted small text-truncate" style="max-width: 250px;">
                                    <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars($h['building_address']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= date('d M Y', strtotime($h['scheduled_date'])) ?></div>
                                <?php if ($h['submitted_at']): ?>
                                    <small class="text-muted d-block">Kirim: <?= date('d/m/Y H:i', strtotime($h['submitted_at'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    $st = $h['status'];
                                    $badge = 'secondary';
                                    $icon = 'circle';
                                    $label = strtoupper($st);
                                    if ($st === 'approved') { $badge = 'success'; $icon = 'check-circle'; $label = 'DISETUJUI'; }
                                    elseif ($st === 'pending_review') { $badge = 'warning text-dark'; $icon = 'hourglass-split'; $label = 'MENUNGGU REVIEW'; }
                                    elseif ($st === 'revision') { $badge = 'danger'; $icon = 'exclamation-circle'; $label = 'PERLU REVISI'; }
                                    elseif ($st === 'in_progress') { $badge = 'info text-dark'; $icon = 'arrow-repeat'; $label = 'BERJALAN'; }
                                    elseif ($st === 'scheduled') { $badge = 'primary'; $icon = 'calendar-event'; $label = 'DIJADWALKAN'; }
                                ?>
                                <span class="badge bg-<?= $badge ?> px-2 py-1">
                                    <i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?>
                                </span>
                            </td>
                            <td class="text-muted small text-truncate" style="max-width: 220px;">
                                <?= htmlspecialchars($h['general_notes'] ?: '-') ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="schedule-detail.php?id=<?= $h['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail Jadwal">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <?php if (in_array($h['status'], ['scheduled', 'in_progress', 'revision'])): ?>
                                        <a href="inspection-form.php?id=<?= $h['id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square"></i> Form
                                        </a>
                                    <?php endif; ?>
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

<?php include __DIR__ . '/../includes/footer.php'; ?>
