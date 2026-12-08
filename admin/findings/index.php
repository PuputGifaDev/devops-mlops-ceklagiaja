<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$pageTitle = 'Monitoring Temuan Kerusakan';
include __DIR__ . '/../../includes/header.php';

// Menangkap parameter filter dari URL
$search = trim($_GET['search'] ?? '');
$priority = $_GET['priority'] ?? '';
$statusFilter = $_GET['status'] ?? '';

// Query dasar dengan JOIN
$query = "
    SELECT f.*, i.inspection_number, b.name AS building_name,
           (SELECT COUNT(*) FROM finding_photos WHERE finding_id = f.id) as photo_count
    FROM inspection_findings f
    JOIN inspections i ON i.id = f.inspection_id
    JOIN buildings b ON b.id = i.building_id
    WHERE 1=1
";
$params = [];

// FIX: gunakan placeholder berbeda untuk setiap LIKE agar tidak kena
// "Invalid parameter number" saat ATTR_EMULATE_PREPARES = false
if ($search !== '') {
    $query .= " AND (f.title LIKE :search1 OR b.name LIKE :search2 OR f.location_description LIKE :search3)";
    $params['search1'] = "%$search%";
    $params['search2'] = "%$search%";
    $params['search3'] = "%$search%";
}
if ($priority !== '') {
    $query .= " AND f.priority = :priority";
    $params['priority'] = $priority;
}
if ($statusFilter !== '') {
    $query .= " AND f.follow_up_status = :status";
    $params['status'] = $statusFilter;
}

$query .= " ORDER BY CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END, f.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$findings = $stmt->fetchAll();

// Hitung statistik
$totalCount = count($findings);
$criticalCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE priority IN ('critical', 'high')")->fetchColumn();
$openCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE follow_up_status = 'open'")->fetchColumn();
$completedCount = (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings WHERE follow_up_status = 'completed'")->fetchColumn();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Daftar Temuan Kerusakan Bangunan</h4>
        <p class="text-muted small mb-0">Pantau seluruh anomali fisik, kerusakan struktural, dan mitigasi resiko bangunan.</p>
    </div>
</div>

<!-- 4 Kartu Metrik Temuan -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-danger">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Prioritas Tinggi/Kritis</div>
                <div class="fs-3 fw-bold text-danger"><?= $criticalCount ?> Kasus</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Status Open (Baru)</div>
                <div class="fs-3 fw-bold text-warning"><?= $openCount ?> Temuan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Telah Diselesaikan</div>
                <div class="fs-3 fw-bold text-success"><?= $completedCount ?> Selesai</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Total Seluruh Temuan</div>
                <div class="fs-3 fw-bold text-dark"><?= (int)$pdo->query("SELECT COUNT(*) FROM inspection_findings")->fetchColumn() ?> Terdata</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari judul temuan, lokasi, atau bangunan..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="priority" class="form-select bg-light">
                    <option value="">Semua Tingkat Prioritas</option>
                    <option value="critical" <?= $priority === 'critical' ? 'selected' : '' ?>>Kritis (Critical)</option>
                    <option value="high" <?= $priority === 'high' ? 'selected' : '' ?>>Tinggi (High)</option>
                    <option value="medium" <?= $priority === 'medium' ? 'selected' : '' ?>>Sedang (Medium)</option>
                    <option value="low" <?= $priority === 'low' ? 'selected' : '' ?>>Rendah (Low)</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select bg-light">
                    <option value="">Semua Status</option>
                    <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Open (Baru)</option>
                    <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $priority !== '' || $statusFilter !== ''): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold text-dark">Data Temuan Kerusakan</h5>
        <span class="badge bg-light text-muted border"><?= count($findings) ?> Temuan Ditemukan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Prioritas</th>
                        <th>Judul & Lokasi Kerusakan</th>
                        <th>Bangunan</th>
                        <th>Status Penanganan</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($findings)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-shield-check text-success fs-1 d-block mb-2"></i>
                                Tidak ada data temuan yang sesuai dengan filter pencarian.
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
                                <span class="badge bg-<?= $prioBadge ?> px-2 py-1"><?= strtoupper($f['priority']) ?></span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($f['title']) ?></div>
                                <small class="text-muted"><i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars($f['location_description']) ?></small>
                                <?php if ($f['photo_count'] > 0): ?>
                                    <span class="badge bg-light text-primary border small ms-1"><i class="bi bi-image me-1"></i><?= $f['photo_count'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><?= htmlspecialchars($f['building_name']) ?></div>
                                <small class="font-monospace text-muted"><?= htmlspecialchars($f['inspection_number']) ?></small>
                            </td>
                            <td>
                                <?php 
                                    $stBadge = 'secondary';
                                    if ($f['follow_up_status'] === 'open') $stBadge = 'danger';
                                    elseif ($f['follow_up_status'] === 'in_progress') $stBadge = 'warning text-dark';
                                    elseif ($f['follow_up_status'] === 'completed') $stBadge = 'success';
                                ?>
                                <span class="badge bg-<?= $stBadge ?> px-2 py-1">
                                    <?= str_replace('_', ' ', strtoupper($f['follow_up_status'])) ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($f['created_at'])) ?></td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="show.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/follow-ups/update.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary" title="Tindak Lanjut">
                                        <i class="bi bi-tools"></i>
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