<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$pageTitle = 'Laporan Resmi Inspeksi Bangunan';
include __DIR__ . '/../../includes/header.php';

// Menangkap filter tanggal dan pencarian
$search = trim($_GET['search'] ?? '');
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$query = "
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.building_type, u.name AS user_name,
           (SELECT COUNT(*) FROM inspection_findings WHERE inspection_id = i.id) as findings_count
    FROM inspections i
    JOIN buildings b ON b.id = i.building_id
    JOIN users u ON u.id = i.assigned_user_id
    WHERE i.status = 'approved'
";
$params = [];

if ($search !== '') {
    $query .= " AND (i.inspection_number LIKE :search OR b.name LIKE :search OR u.name LIKE :search)";
    $params['search'] = "%$search%";
}

if ($start_date !== '' && $end_date !== '') {
    $query .= " AND DATE(i.approved_at) BETWEEN :start AND :end";
    $params['start'] = $start_date;
    $params['end'] = $end_date;
}

$query .= " ORDER BY i.approved_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll();

// Total statistik
$totalApproved = count($reports);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Arsip Laporan Inspeksi Resmi</h4>
        <p class="text-muted small mb-0">Daftar laporan hasil pemeriksaan kelaikan yang telah diverifikasi dan disetujui untuk dicetak.</p>
    </div>
    <div>
        <a href="<?= BASE_URL ?>public/reports/generate.php" target="_blank" class="btn btn-outline-primary shadow-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Portal Cetak Publik
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nomor, bangunan, atau petugas..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light">Tgl Approve:</span>
                    <input type="date" name="start_date" class="form-control bg-light" value="<?= htmlspecialchars($start_date) ?>">
                    <span class="input-group-text bg-light">-</span>
                    <input type="date" name="end_date" class="form-control bg-light" value="<?= htmlspecialchars($end_date) ?>">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $start_date !== '' || $end_date !== ''): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold text-dark">Laporan Disetujui (Approved)</h5>
        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><?= $totalApproved ?> Laporan Terverifikasi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Inspeksi</th>
                        <th>Bangunan & Kategori</th>
                        <th>Petugas Pelapor</th>
                        <th>Tgl. Disetujui</th>
                        <th>Temuan Kerusakan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-x fs-1 d-block mb-3 opacity-50"></i>
                                Tidak ada laporan inspeksi yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $r): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="font-monospace text-primary fw-bold small"><?= htmlspecialchars($r['inspection_number']) ?></span>
                                <div class="small text-muted"><?= htmlspecialchars($r['title'] ?: 'Inspeksi Kelaikan') ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($r['building_name']) ?></div>
                                <span class="badge bg-light text-muted border small"><?= htmlspecialchars($r['building_type'] ?: 'Umum') ?></span>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><i class="bi bi-person text-primary me-1"></i><?= htmlspecialchars($r['user_name']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-success"><i class="bi bi-check-circle me-1"></i><?= date('d M Y', strtotime($r['approved_at'])) ?></div>
                                <small class="text-muted"><?= date('H:i', strtotime($r['approved_at'])) ?> WIB</small>
                            </td>
                            <td>
                                <?php if ($r['findings_count'] > 0): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning-subtle">
                                        <?= $r['findings_count'] ?> Temuan Kerusakan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                        Nihil Kerusakan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="detail.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-info" title="Lihat Rincian Laporan">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="print.php?id=<?= $r['id'] ?>" target="_blank" class="btn btn-sm btn-dark" title="Cetak Lembar Resmi">
                                        <i class="bi bi-printer me-1"></i> Cetak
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
