<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user'); // Hanya petugas yang bisa masuk

$pageTitle = 'Dashboard Petugas Inspeksi';
include __DIR__ . '/../includes/header.php';

$userId = $_SESSION['user_id'];

// Hitung statistik petugas
$stmtStats = $pdo->prepare("
    SELECT 
        COUNT(*) as total_tasks,
        SUM(CASE WHEN status IN ('scheduled', 'in_progress') THEN 1 ELSE 0 END) as pending_tasks,
        SUM(CASE WHEN status = 'revision' THEN 1 ELSE 0 END) as revision_tasks,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_tasks
    FROM inspections 
    WHERE assigned_user_id = ?
");
$stmtStats->execute([$userId]);
$stats = $stmtStats->fetch();

$totalTasks = (int)($stats['total_tasks'] ?? 0);
$pendingTasks = (int)($stats['pending_tasks'] ?? 0);
$revTasks = (int)($stats['revision_tasks'] ?? 0);
$approvedTasks = (int)($stats['approved_tasks'] ?? 0);

// Ambil tugas aktif terdekat (scheduled, in_progress, revision)
$stmtTasks = $pdo->prepare("
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.building_type, b.address AS building_address 
    FROM inspections i
    JOIN buildings b ON b.id = i.building_id
    WHERE i.assigned_user_id = ? AND i.status IN ('scheduled', 'in_progress', 'revision')
    ORDER BY CASE i.status WHEN 'revision' THEN 1 WHEN 'in_progress' THEN 2 ELSE 3 END, i.scheduled_date ASC 
    LIMIT 5
");
$stmtTasks->execute([$userId]);
$activeTasks = $stmtTasks->fetchAll();

// Ambil temuan terbaru yang dilaporkan oleh user ini
$stmtMyFindings = $pdo->prepare("
    SELECT f.*, b.name AS building_name, i.inspection_number
    FROM inspection_findings f
    JOIN inspections i ON i.id = f.inspection_id
    JOIN buildings b ON b.id = i.building_id
    WHERE i.assigned_user_id = ?
    ORDER BY f.created_at DESC
    LIMIT 4
");
$stmtMyFindings->execute([$userId]);
$myFindings = $stmtMyFindings->fetchAll();
?>

<!-- Banner Sambutan Petugas -->
<div class="card border-0 shadow-sm mb-4 bg-dark text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <div class="card-body p-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-info text-dark mb-2 fw-bold px-3 py-1">PETUGAS INSPEKTUR LAPANGAN</span>
                <h3 class="fw-bold mb-1">Halo, <?= esc(currentUserName()) ?>! 👷‍♂️</h3>
                <p class="mb-0 text-white-50">Lakukan pemeriksaan berkala sesuai standar keselamatan. Catat checklist dan dokumentasikan setiap temuan kerusakan.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="schedules.php" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-calendar-check me-1"></i> Lihat Jadwal Saya
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 4 Kartu Metrik Petugas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Tugas Saya</div>
                        <div class="fs-2 fw-bold text-dark"><?= $totalTasks ?></div>
                        <small class="text-muted">Semua Penugasan</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-clipboard2-check fs-3"></i>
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
                        <div class="text-muted small fw-bold text-uppercase">Menunggu Tindakan</div>
                        <div class="fs-2 fw-bold text-warning"><?= $pendingTasks ?></div>
                        <small class="text-warning"><i class="bi bi-hourglass me-1"></i>Belum Submit</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-play-circle fs-3"></i>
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
                        <div class="fs-2 fw-bold text-danger"><?= $revTasks ?></div>
                        <small class="text-danger"><i class="bi bi-exclamation-circle me-1"></i>Catatan Admin</small>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-pencil-square fs-3"></i>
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
                        <div class="text-muted small fw-bold text-uppercase">Telah Disetujui</div>
                        <div class="fs-2 fw-bold text-success"><?= $approvedTasks ?></div>
                        <small class="text-success"><i class="bi bi-check-all me-1"></i>Selesai Sempurna</small>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-award fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Tugas Aktif Terdekat -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-list-task text-primary me-2"></i>Tugas Inspeksi Aktif & Mendesak</h6>
                <a href="schedules.php" class="btn btn-sm btn-outline-primary">Semua Jadwal</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Inspeksi</th>
                                <th>Bangunan</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($activeTasks)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-check2-circle text-success fs-1 d-block mb-2"></i>
                                        Tidak ada tugas aktif saat ini. Semua inspeksi selesai dikerjakan!
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($activeTasks as $t): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="font-monospace fw-bold text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small">
                                            <?= esc($t['inspection_number']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($t['building_name']) ?></div>
                                        <small class="text-muted"><i class="bi bi-geo-alt text-danger me-1"></i><?= esc($t['building_address']) ?></small>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= date('d M Y', strtotime($t['scheduled_date'])) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($t['status'] === 'revision'): ?>
                                            <span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>REVISI</span>
                                        <?php elseif ($t['status'] === 'in_progress'): ?>
                                            <span class="badge bg-info text-dark"><i class="bi bi-arrow-repeat me-1"></i>SEDANG BERJALAN</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary"><i class="bi bi-calendar-event me-1"></i>TERJADWAL</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="inspection-form.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary fw-semibold shadow-sm">
                                            <i class="bi bi-pencil-square me-1"></i> Kerjakan
                                        </a>
                                        <a href="schedule-detail.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-light border" title="Detail">
                                            <i class="bi bi-eye"></i>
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
    </div>

    <!-- Temuan Kerusakan Terakhir yang Dicatat Petugas -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-octagon text-danger me-2"></i>Temuan Terakhir Anda</h6>
            </div>
            <div class="card-body p-3">
                <?php if (empty($myFindings)): ?>
                    <div class="text-center text-muted py-4 small">
                        Belum ada temuan kerusakan yang Anda laporkan.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($myFindings as $mf): ?>
                            <div class="p-3 rounded border bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-<?= $mf['priority'] === 'critical' ? 'danger' : ($mf['priority'] === 'high' ? 'warning text-dark' : 'info text-dark') ?> small">
                                        <?= strtoupper($mf['priority']) ?>
                                    </span>
                                    <span class="small text-muted"><?= date('d/m/Y', strtotime($mf['created_at'])) ?></span>
                                </div>
                                <div class="fw-bold small text-dark mb-1"><?= esc($mf['title']) ?></div>
                                <div class="small text-muted text-truncate mb-2"><i class="bi bi-building me-1"></i><?= esc($mf['building_name']) ?></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark border small">Status: <?= strtoupper(str_replace('_', ' ', $mf['follow_up_status'])) ?></span>
                                    <a href="findings.php?inspection_id=<?= $mf['inspection_id'] ?>" class="small fw-semibold text-primary text-decoration-none">Lihat <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
