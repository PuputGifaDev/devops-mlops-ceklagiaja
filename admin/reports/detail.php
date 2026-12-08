<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// Ambil data inspeksi
$stmt = $pdo->prepare("SELECT i.*, b.name AS building_name, b.address AS building_address, u.name AS user_name FROM inspections i JOIN buildings b ON b.id = i.building_id JOIN users u ON u.id = i.assigned_user_id WHERE i.id = ? AND i.status = 'approved'");
$stmt->execute([$id]);
$ins = $stmt->fetch();

if (!$ins) die('Laporan tidak ditemukan atau belum disetujui.');

// Ambil detail checklist
$stmtDetail = $pdo->prepare("
    SELECT d.*, c.item_name, c.description AS item_desc, k.name AS category_name 
    FROM inspection_details d
    JOIN checklist_items c ON c.id = d.checklist_item_id
    JOIN inspection_categories k ON k.id = c.category_id
    WHERE d.inspection_id = ?
    ORDER BY k.sort_order, c.sort_order
");
$stmtDetail->execute([$id]);
$details = $stmtDetail->fetchAll();

// Ambil temuan
$stmtFindings = $pdo->prepare("SELECT * FROM inspection_findings WHERE inspection_id = ? ORDER BY priority DESC");
$stmtFindings->execute([$id]);
$findings = $stmtFindings->fetchAll();

$pageTitle = 'Detail Laporan';
include __DIR__ . '/../../includes/header.php';
?>

<div class="mb-3 d-flex justify-content-between">
    <a href="index.php" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    <a href="print.php?id=<?= $id ?>" target="_blank" class="btn btn-dark btn-sm"><i class="bi bi-printer"></i> Cetak Laporan</a>
</div>

<!-- Info Utama -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($ins['building_name']) ?></h4>
                <p class="text-muted mb-3"><?= htmlspecialchars($ins['building_address']) ?></p>
                <span class="badge bg-success mb-2">Disetujui pada <?= date('d F Y', strtotime($ins['approved_at'])) ?></span>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="font-monospace fw-bold fs-5 mb-1"><?= htmlspecialchars($ins['inspection_number']) ?></div>
                <div class="text-muted small">Petugas: <?= htmlspecialchars($ins['user_name']) ?></div>
                <div class="text-muted small">Tgl Inspeksi: <?= date('d M Y', strtotime($ins['scheduled_date'])) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Checklist Hasil -->
    <div class="col-md-7 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Hasil Pemeriksaan Checklist</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Item</th>
                                <th>Kondisi</th>
                                <th class="pe-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $currentCat = '';
                            foreach ($details as $d): 
                                if ($currentCat !== $d['category_name']):
                                    $currentCat = $d['category_name'];
                            ?>
                                <tr class="table-secondary">
                                    <td colspan="3" class="fw-bold small ps-4 py-2"><?= htmlspecialchars($currentCat) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td class="ps-4 small"><?= htmlspecialchars($d['item_name']) ?></td>
                                <td>
                                    <?php 
                                        $condBadge = 'success';
                                        if($d['condition_status'] == 'attention') $condBadge = 'warning text-dark';
                                        if($d['condition_status'] == 'damaged') $condBadge = 'danger';
                                        if($d['condition_status'] == 'not_checked') $condBadge = 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $condBadge ?>"><?= strtoupper($d['condition_status']) ?></span>
                                </td>
                                <td class="small pe-4 text-muted"><?= htmlspecialchars($d['notes'] ?: '-') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Temuan -->
    <div class="col-md-5 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Temuan Kerusakan</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($findings)): ?>
                    <div class="text-center text-muted py-5 small">Tidak ada temuan kerusakan.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($findings as $f): ?>
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold small"><?= htmlspecialchars($f['title']) ?></span>
                                    <span class="badge bg-<?= $f['priority'] === 'critical' || $f['priority'] === 'high' ? 'danger' : 'warning text-dark' ?>"><?= strtoupper($f['priority']) ?></span>
                                </div>
                                <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($f['location_description']) ?></div>
                                <div class="small"><?= nl2br(htmlspecialchars($f['description'])) ?></div>
                                <?php if ($f['recommendation']): ?>
                                    <div class="small mt-2 text-primary bg-primary bg-opacity-10 p-2 rounded">
                                        <strong>Rekomendasi:</strong> <?= htmlspecialchars($f['recommendation']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>