<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$pageTitle = 'Tindak Lanjut Temuan & Perbaikan';
include __DIR__ . '/../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$query = "
    SELECT f.*, b.name AS building_name, i.inspection_number,
           (SELECT COUNT(*) FROM follow_ups WHERE finding_id = f.id) as log_count,
           (SELECT MAX(created_at) FROM follow_ups WHERE finding_id = f.id) as last_update_at
    FROM inspection_findings f
    JOIN inspections i ON i.id = f.inspection_id
    JOIN buildings b ON b.id = i.building_id
    WHERE 1=1
";
$params = [];

// FIX: placeholder berbeda untuk tiap LIKE agar tidak kena
// "Invalid parameter number" saat ATTR_EMULATE_PREPARES = false
if ($search !== '') {
    $query .= " AND (f.title LIKE :search1 OR b.name LIKE :search2 OR f.location_description LIKE :search3)";
    $params['search1'] = "%$search%";
    $params['search2'] = "%$search%";
    $params['search3'] = "%$search%";
}

if ($statusFilter !== '') {
    $query .= " AND f.follow_up_status = :status";
    $params['status'] = $statusFilter;
}

$query .= "
    ORDER BY 
        CASE f.follow_up_status 
            WHEN 'open' THEN 1 
            WHEN 'in_progress' THEN 2 
            WHEN 'completed' THEN 3 
            ELSE 4 
        END ASC, 
        f.created_at DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$findings = $stmt->fetchAll();

// Hitung statistik
$openCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE follow_up_status = 'open'")->fetchColumn();
$progressCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE follow_up_status = 'in_progress'")->fetchColumn();
$completedCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE follow_up_status = 'completed'")->fetchColumn();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manajemen Tindak Lanjut Perbaikan</h4>
        <p class="text-muted small mb-0">Kelola status penanganan temuan kerusakan bangunan dari pelaporan hingga perbaikan selesai.</p>
    </div>
</div>

<!-- 3 Status Progress Bar / Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="index.php?status=open" class="text-decoration-none">
            <div class="card border-0 shadow-sm border-start border-4 border-danger h-100 <?= $statusFilter === 'open' ? 'bg-danger bg-opacity-10' : '' ?>">
                <div class="card-body">
                    <div class="text-danger small fw-bold text-uppercase">1. Belum Ditangani (Open)</div>
                    <div class="fs-2 fw-bold text-danger"><?= $openCount ?> Kasus</div>
                    <small class="text-muted">Memerlukan penugasan teknisi</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="index.php?status=in_progress" class="text-decoration-none">
            <div class="card border-0 shadow-sm border-start border-4 border-warning h-100 <?= $statusFilter === 'in_progress' ? 'bg-warning bg-opacity-10' : '' ?>">
                <div class="card-body">
                    <div class="text-warning small fw-bold text-uppercase">2. Sedang Dikerjakan (In Progress)</div>
                    <div class="fs-2 fw-bold text-warning"><?= $progressCount ?> Progres</div>
                    <small class="text-muted">Dalam proses perbaikan fisik</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="index.php?status=completed" class="text-decoration-none">
            <div class="card border-0 shadow-sm border-start border-4 border-success h-100 <?= $statusFilter === 'completed' ? 'bg-success bg-opacity-10' : '' ?>">
                <div class="card-body">
                    <div class="text-success small fw-bold text-uppercase">3. Selesai Diperbaiki (Completed)</div>
                    <div class="fs-2 fw-bold text-success"><?= $completedCount ?> Selesai</div>
                    <small class="text-muted">Telah ditutup & diverifikasi</small>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari temuan atau gedung..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select bg-light">
                    <option value="">Semua Status Tindak Lanjut</option>
                    <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Open (Belum Ditangani)</option>
                    <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>In Progress (Sedang Dikerjakan)</option>
                    <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $statusFilter !== ''): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold text-dark">Daftar Tindak Lanjut Temuan</h5>
        <span class="badge bg-light text-muted border"><?= count($findings) ?> Temuan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Temuan & Prioritas</th>
                        <th>Gedung Bangunan</th>
                        <th>Status Penanganan</th>
                        <th>Catatan Log Progres</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($findings)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-check2-circle text-success fs-1 d-block mb-2"></i>
                                Tidak ada data temuan yang memerlukan tindak lanjut pada filter ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($findings as $f): ?>
                        <tr>
                            <td class="ps-4">
                                <?php 
                                    $prioBadge = 'secondary';
                                    if($f['priority'] == 'critical') $prioBadge = 'danger';
                                    elseif($f['priority'] == 'high') $prioBadge = 'warning text-dark';
                                    elseif($f['priority'] == 'medium') $prioBadge = 'info text-dark';
                                ?>
                                <span class="badge bg-<?= $prioBadge ?> mb-1"><?= strtoupper($f['priority']) ?></span>
                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($f['title']) ?></div>
                                <div class="small text-muted font-monospace"><?= htmlspecialchars($f['inspection_number']) ?> • <?= htmlspecialchars($f['location_description']) ?></div>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><?= htmlspecialchars($f['building_name']) ?></div>
                            </td>
                            <td>
                                <?php 
                                    $statusBadge = 'secondary';
                                    if($f['follow_up_status'] == 'open') $statusBadge = 'danger';
                                    elseif($f['follow_up_status'] == 'in_progress') $statusBadge = 'warning text-dark';
                                    elseif($f['follow_up_status'] == 'completed') $statusBadge = 'success';
                                ?>
                                <span class="badge bg-<?= $statusBadge ?> px-3 py-2">
                                    <?= str_replace('_', ' ', strtoupper($f['follow_up_status'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border small">
                                    <i class="bi bi-chat-left-dots text-primary me-1"></i><?= $f['log_count'] ?> Update
                                </span>
                                <?php if ($f['last_update_at']): ?>
                                    <small class="text-muted d-block mt-1"><?= date('d/m/Y', strtotime($f['last_update_at'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="update.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-primary fw-semibold">
                                        <i class="bi bi-arrow-repeat me-1"></i> Update Status
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/findings/show.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Lihat Temuan Lengkap">
                                        <i class="bi bi-eye"></i>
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