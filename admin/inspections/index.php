<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$pageTitle = 'Jadwal & Manajemen Inspeksi';
include __DIR__ . '/../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$status_filter = $_GET['status'] ?? '';

// Query dengan JOIN buildings dan users (petugas)
$query = "
    SELECT i.*, 
           b.name AS building_name,
           b.code AS building_code,
           b.building_type,
           u.name AS inspector_name
    FROM inspections i
    JOIN buildings b ON b.id = i.building_id
    JOIN users u ON u.id = i.assigned_user_id
    WHERE 1=1
";

$params = [];
if ($search !== '') {
    $query .= " AND (i.inspection_number LIKE :search OR b.name LIKE :search OR u.name LIKE :search)";
    $params['search'] = "%$search%";
}
if ($status_filter !== '') {
    $query .= " AND i.status = :status";
    $params['status'] = $status_filter;
}

$query .= " ORDER BY i.scheduled_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$inspections = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manajemen Jadwal Inspeksi</h4>
        <p class="text-muted small mb-0">Kelola penugasan inspektor, pantau proses pemeriksaan, dan setujui laporan kelaikan.</p>
    </div>
    <a href="create.php" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-calendar-plus me-2"></i> Buat Jadwal Baru
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header bg-white py-3 border-bottom">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nomor inspeksi, bangunan, petugas..." value="<?= htmlspecialchars((string)$search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select bg-light">
                    <option value="">Semua Status Inspeksi</option>
                    <option value="scheduled" <?= $status_filter == 'scheduled' ? 'selected' : '' ?>>Dijadwalkan (Scheduled)</option>
                    <option value="in_progress" <?= $status_filter == 'in_progress' ? 'selected' : '' ?>>Sedang Berjalan (In Progress)</option>
                    <option value="pending_review" <?= $status_filter == 'pending_review' ? 'selected' : '' ?>>Menunggu Review (Pending Review)</option>
                    <option value="revision" <?= $status_filter == 'revision' ? 'selected' : '' ?>>Perlu Revisi (Revision)</option>
                    <option value="approved" <?= $status_filter == 'approved' ? 'selected' : '' ?>>Disetujui (Approved)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                <?php if($search || $status_filter): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-uppercase small text-muted fw-bold">No. Inspeksi</th>
                        <th class="text-uppercase small text-muted fw-bold">Bangunan</th>
                        <th class="text-uppercase small text-muted fw-bold">Petugas Inspektur</th>
                        <th class="text-uppercase small text-muted fw-bold">Tanggal</th>
                        <th class="text-uppercase small text-muted fw-bold">Status</th>
                        <th class="text-end pe-4 text-uppercase small text-muted fw-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inspections)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <h6 class="fw-semibold">Tidak ada jadwal inspeksi yang cocok</h6>
                                    <p class="small text-muted mb-0">Coba ubah kata kunci pencarian atau buat jadwal baru.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inspections as $ins): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="font-monospace fw-bold text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small">
                                    <?= htmlspecialchars((string)($ins['inspection_number'] ?? '-')) ?>
                                </span>
                                <div class="text-muted small mt-1"><?= htmlspecialchars((string)($ins['title'] ?: 'Inspeksi Rutin')) ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars((string)($ins['building_name'] ?? '-')) ?>
                                </div>
                                <small class="text-muted"><i class="bi bi-building me-1"></i><?= htmlspecialchars((string)($ins['building_type'] ?? 'Umum')) ?></small>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><i class="bi bi-person-badge text-primary me-1"></i><?= htmlspecialchars((string)($ins['inspector_name'] ?? '-')) ?></div>
                            </td>
                            <td>
                                <div class="small fw-semibold">
                                    <?= date('d M Y', strtotime($ins['scheduled_date'] ?? 'now')) ?>
                                </div>
                            </td>
                            <td>
                                <?php 
                                    $status_val = $ins['status'] ?? 'scheduled';
                                    $badgeClass = 'secondary';
                                    $icon = 'circle';
                                    $label = strtoupper(str_replace('_', ' ', (string)$status_val));
                                    if($status_val == 'pending_review') { $badgeClass = 'warning text-dark'; $icon = 'hourglass-split'; $label = 'MENUNGGU REVIEW'; }
                                    elseif($status_val == 'approved') { $badgeClass = 'success'; $icon = 'check-circle'; $label = 'DISETUJUI'; }
                                    elseif($status_val == 'revision') { $badgeClass = 'danger'; $icon = 'exclamation-circle'; $label = 'PERLU REVISI'; }
                                    elseif($status_val == 'in_progress') { $badgeClass = 'info text-dark'; $icon = 'arrow-repeat'; $label = 'SEDANG BERJALAN'; }
                                    elseif($status_val == 'scheduled') { $badgeClass = 'primary'; $icon = 'calendar-event'; $label = 'TERJADWAL'; }
                                ?>
                                <span class="badge bg-<?= $badgeClass ?> px-2 py-1">
                                    <i class="bi bi-<?= $icon ?> me-1"></i> <?= $label ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($ins['status'] === 'pending_review'): ?>
                                    <a href="review.php?id=<?= (int)$ins['id'] ?>" class="btn btn-sm btn-warning text-dark fw-bold shadow-sm">
                                        <i class="bi bi-pencil-square me-1"></i> Review
                                    </a>
                                <?php endif; ?>
                                <a href="show.php?id=<?= (int)$ins['id'] ?>" class="btn btn-sm btn-light border fw-medium shadow-sm">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                                <?php if ($ins['status'] === 'approved'): ?>
                                    <a href="<?= BASE_URL ?>admin/reports/print.php?id=<?= (int)$ins['id'] ?>" target="_blank" class="btn btn-sm btn-outline-dark shadow-sm" title="Cetak Laporan">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                <?php endif; ?>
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
