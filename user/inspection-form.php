<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$id = (int)($_GET['id'] ?? 0);

// PROSES SIMPAN DRAFT / SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? 'draft';
    $general_notes = trim($_POST['general_notes'] ?? '');
    $details = $_POST['details'] ?? []; // array [detail_id => ['status' => 'good', 'notes' => '...']]

    try {
        $pdo->beginTransaction();

        // Update status inspeksi & catatan umum
        $newStatus = ($action === 'submit') ? 'pending_review' : 'in_progress';
        $submittedAt = ($action === 'submit') ? date('Y-m-d H:i:s') : null;
        
        $stmtUpdate = $pdo->prepare("
            UPDATE inspections 
            SET status = ?, 
                general_notes = ?, 
                started_at = COALESCE(started_at, NOW()),
                submitted_at = COALESCE(?, submitted_at)
            WHERE id = ? AND assigned_user_id = ?
        ");
        $stmtUpdate->execute([$newStatus, $general_notes, $submittedAt, $id, $_SESSION['user_id']]);

        // Simpan detail checklist
        $stmtDetail = $pdo->prepare("UPDATE inspection_details SET condition_status = ?, notes = ? WHERE id = ? AND inspection_id = ?");
        foreach ($details as $detailId => $data) {
            $statusVal = in_array($data['status'] ?? '', ['good', 'attention', 'damaged', 'not_checked']) ? $data['status'] : 'not_checked';
            $stmtDetail->execute([$statusVal, $data['notes'] ?? null, $detailId, $id]);
        }

        // Catat log
        $actionDesc = ($action === 'submit') ? 'mengirimkan laporan inspeksi untuk review' : 'menyimpan draft checklist inspeksi';
        $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, ?, 'inspections', ?, ?, ?, NOW())");
        $stmtLog->execute([$_SESSION['user_id'], strtoupper($action), $id, "Petugas " . currentUserName() . " $actionDesc (ID: $id).", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

        $pdo->commit();
        setFlash('success', $action === 'submit' ? 'Laporan inspeksi berhasil dikirimkan ke administrator untuk direview.' : 'Draft checklist berhasil disimpan.');
        header('Location: schedules.php');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

// AMBIL DATA INSPEKSI
$stmt = $pdo->prepare("
    SELECT i.*, b.name AS building_name, b.code AS building_code, b.address AS building_address, b.building_type 
    FROM inspections i 
    JOIN buildings b ON b.id = i.building_id 
    WHERE i.id = ? AND i.assigned_user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$ins = $stmt->fetch();

if (!$ins || !in_array($ins['status'], ['scheduled', 'in_progress', 'revision'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data tidak ditemukan atau form inspeksi sudah dikunci (status: " . htmlspecialchars($ins['status'] ?? 'unknown') . ").</div><a href='schedules.php' class='btn btn-primary'>Kembali ke Jadwal</a></div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// AMBIL DETAIL CHECKLIST (JOIN dengan master checklist)
$stmtD = $pdo->prepare("
    SELECT d.*, c.item_name, c.description AS item_desc, c.requires_note, c.requires_photo, k.name AS category_name
    FROM inspection_details d
    JOIN checklist_items c ON c.id = d.checklist_item_id
    JOIN inspection_categories k ON k.id = c.category_id
    WHERE d.inspection_id = ?
    ORDER BY k.sort_order, c.sort_order
");
$stmtD->execute([$id]);
$details = $stmtD->fetchAll();

// Ambil temuan kerusakan yang sudah dicatat
$stmtFindings = $pdo->prepare("SELECT id, title, priority, follow_up_status FROM inspection_findings WHERE inspection_id = ?");
$stmtFindings->execute([$id]);
$findingsList = $stmtFindings->fetchAll();

$pageTitle = 'Form Pemeriksaan Lapangan: ' . $ins['building_name'];
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <a href="schedules.php" class="btn btn-light border btn-sm mb-1"><i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal</a>
        <h4 class="fw-bold mb-0">Formulir Inspeksi Lapangan</h4>
        <small class="text-muted">No: <span class="font-monospace fw-bold text-primary"><?= esc($ins['inspection_number']) ?></span> | Bangunan: <b><?= esc($ins['building_name']) ?></b></small>
    </div>
    <div>
        <a href="finding-form.php?inspection_id=<?= $id ?>" class="btn btn-danger fw-bold shadow-sm">
            <i class="bi bi-exclamation-triangle me-1"></i> + Catat Temuan Kerusakan
        </a>
    </div>
</div>

<?php if ($ins['status'] === 'revision' && $ins['review_notes']): ?>
    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-exclamation-circle-fill fs-3 text-danger flex-shrink-0"></i>
        <div>
            <strong>Catatan Permintaan Revisi:</strong><br>
            <?= nl2br(esc($ins['review_notes'])) ?>
        </div>
    </div>
<?php endif; ?>

<form method="POST" id="inspectionForm">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="action" id="formAction" value="draft">

    <div class="row g-4">
        <!-- Checklist Utama -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-card-checklist text-primary me-2"></i>Item Pemeriksaan Fisik Bangunan</h5>
                    <span class="badge bg-light text-muted border"><?= count($details) ?> Item Checklist</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" width="38%">Item Pemeriksaan</th>
                                    <th width="24%">Kondisi Fisik</th>
                                    <th width="38%">Catatan Lapangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $currentCat = '';
                                foreach($details as $d): 
                                    if ($currentCat !== $d['category_name']):
                                        $currentCat = $d['category_name'];
                                ?>
                                    <tr class="table-secondary">
                                        <td colspan="3" class="ps-4 fw-bold py-2 text-dark bg-secondary bg-opacity-10">
                                            <i class="bi bi-folder2-open me-2 text-primary"></i><?= esc($currentCat) ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark"><?= esc($d['item_name']) ?></div>
                                        <?php if($d['item_desc']): ?>
                                            <small class="text-muted d-block"><?= esc($d['item_desc']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <select name="details[<?= $d['id'] ?>][status]" class="form-select form-select-sm condition-selector">
                                            <option value="not_checked" <?= $d['condition_status'] == 'not_checked' ? 'selected' : '' ?>>⚪ Belum Dicek</option>
                                            <option value="good" <?= $d['condition_status'] == 'good' ? 'selected' : '' ?>>🟢 Baik (Good)</option>
                                            <option value="attention" <?= $d['condition_status'] == 'attention' ? 'selected' : '' ?>>🟡 Perlu Perhatian</option>
                                            <option value="damaged" <?= $d['condition_status'] == 'damaged' ? 'selected' : '' ?>>🔴 Rusak (Damaged)</option>
                                        </select>
                                    </td>
                                    <td class="pe-3">
                                        <input type="text" name="details[<?= $d['id'] ?>][notes]" class="form-control form-control-sm" value="<?= esc($d['notes'] ?? '') ?>" placeholder="Tuliskan catatan kondisi...">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Samping: Temuan Terdaftar & Catatan Umum -->
        <div class="col-lg-4">
            <!-- Kartu Temuan Kerusakan Terkait -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Temuan Kerusakan (<?= count($findingsList) ?>)</h6>
                    <a href="findings.php?inspection_id=<?= $id ?>" class="small text-decoration-none fw-semibold">Kelola</a>
                </div>
                <div class="card-body p-3">
                    <?php if (empty($findingsList)): ?>
                        <div class="text-center py-3 text-muted small">
                            Belum ada temuan kerusakan yang dicatat.
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2 mb-3">
                            <?php foreach ($findingsList as $fl): ?>
                                <div class="p-2 bg-light rounded border small d-flex justify-content-between align-items-center">
                                    <div class="text-truncate me-2">
                                        <span class="badge bg-<?= $fl['priority'] === 'critical' ? 'danger' : ($fl['priority'] === 'high' ? 'warning text-dark' : 'info text-dark') ?> me-1">
                                            <?= strtoupper($fl['priority']) ?>
                                        </span>
                                        <?= esc($fl['title']) ?>
                                    </div>
                                    <a href="findings.php?inspection_id=<?= $id ?>" class="text-secondary"><i class="bi bi-chevron-right"></i></a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="finding-form.php?inspection_id=<?= $id ?>" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-plus-circle me-1"></i> Catat Temuan Baru
                    </a>
                </div>
            </div>

            <!-- Kartu Catatan Umum & Finalisasi -->
            <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 80px;">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text text-primary me-2"></i>Catatan Umum & Simpan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Kesimpulan Umum Hasil Inspeksi</label>
                        <textarea name="general_notes" class="form-control" rows="5" placeholder="Tuliskan gambaran ringkas kondisi kelayakan bangunan secara menyeluruh..."><?= esc($ins['general_notes'] ?? '') ?></textarea>
                    </div>

                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i> <strong>Draft:</strong> dapat disimpan berkali-kali. <br>
                        <strong>Kirim:</strong> akan mengunci lembar kerja dan meneruskannya ke administrator.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" onclick="document.getElementById('formAction').value='draft'" class="btn btn-warning py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Sebagai Draft
                        </button>
                        <button type="submit" onclick="document.getElementById('formAction').value='submit'; return confirm('Apakah Anda yakin ingin mengirim hasil inspeksi ini? Setelah dikirim, data tidak dapat diedit kembali kecuali admin meminta revisi.')" class="btn btn-primary py-2 fw-bold shadow-sm">
                            <i class="bi bi-send-check me-1"></i> Kirim Laporan Selesai
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
