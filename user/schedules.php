<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$pageTitle = 'Jadwal Penugasan Inspeksi';
include __DIR__ . '/../includes/header.php';

$userId = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$query = "
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.building_type, b.address AS building_address,
           (SELECT COUNT(*) FROM inspection_findings WHERE inspection_id = i.id) as findings_count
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

$query .= " ORDER BY CASE i.status WHEN 'revision' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'scheduled' THEN 3 ELSE 4 END, i.scheduled_date ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$schedules = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Daftar Jadwal Penugasan Saya</h4>
        <p class="text-muted small mb-0">Periksa bangunan yang ditugaskan kepada Anda dan lakukan pengisian lembar inspeksi lapangan.</p>
    </div>
</div>

<!-- Filter Box -->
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
                    <option value="">Semua Status Jadwal</option>
                    <option value="scheduled" <?= $statusFilter === 'scheduled' ? 'selected' : '' ?>>Dijadwalkan (Scheduled)</option>
                    <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>Sedang Berjalan (In Progress)</option>
                    <option value="revision" <?= $statusFilter === 'revision' ? 'selected' : '' ?>>Perlu Revisi (Revision)</option>
                    <option value="pending_review" <?= $statusFilter === 'pending_review' ? 'selected' : '' ?>>Menunggu Review (Pending Review)</option>
                    <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Disetujui (Approved)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $statusFilter !== ''): ?>
                    <a href="schedules.php" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Jadwal Tugas Aktif</h5>
        <span class="badge bg-light text-dark border"><?= count($schedules) ?> Penugasan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Inspeksi</th>
                        <th>Bangunan</th>
                        <th>Tanggal Terjadwal</th>
                        <th>Status</th>
                        <th>Temuan Kerusakan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Tidak ada jadwal inspeksi yang cocok dengan filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($schedules as $s): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="font-monospace small fw-bold text-primary bg-primary bg-opacity-10 px-2 py-1 rounded">
                                    <?= esc($s['inspection_number']) ?>
                                </span>
                                <div class="text-muted small mt-1"><?= esc($s['title'] ?: 'Inspeksi Kelaikan') ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($s['building_name']) ?></div>
                                <small class="text-muted text-truncate d-block" style="max-width: 250px;">
                                    <i class="bi bi-geo-alt text-danger me-1"></i><?= esc($s['building_address']) ?>
                                </small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($s['scheduled_date'])) ?></div>
                            </td>
                            <td>
                                <?php 
                                    $st = $s['status'];
                                    $badge = 'secondary';
                                    $icon = 'circle';
                                    $label = strtoupper(str_replace('_', ' ', $st));
                                    if ($st === 'approved') { $badge = 'success'; $icon = 'check-circle'; $label = 'DISETUJUI'; }
                                    elseif ($st === 'pending_review') { $badge = 'warning text-dark'; $icon = 'hourglass-split'; $label = 'MENUNGGU REVIEW'; }
                                    elseif ($st === 'revision') { $badge = 'danger'; $icon = 'exclamation-circle'; $label = 'PERLU REVISI'; }
                                    elseif ($st === 'in_progress') { $badge = 'info text-dark'; $icon = 'arrow-repeat'; $label = 'SEDANG BERJALAN'; }
                                    elseif ($st === 'scheduled') { $badge = 'primary'; $icon = 'calendar-event'; $label = 'DIJADWALKAN'; }
                                ?>
                                <span class="badge bg-<?= $badge ?> px-2 py-1">
                                    <i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($s['findings_count'] > 0): ?>
                                    <a href="findings.php?inspection_id=<?= $s['id'] ?>" class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle text-decoration-none">
                                        <i class="bi bi-exclamation-triangle me-1"></i><?= $s['findings_count'] ?> Temuan
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">0 Temuan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="schedule-detail.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail Jadwal">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <?php if (in_array($s['status'], ['scheduled', 'in_progress', 'revision'])): ?>
                                        <a href="inspection-form.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-primary fw-semibold">
                                            <i class="bi bi-pencil-square me-1"></i> Form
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
