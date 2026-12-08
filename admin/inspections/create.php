<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

// Ambil data bangunan dan user untuk dropdown
$buildings = $pdo->query("SELECT id, name, code FROM buildings WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$users = $pdo->query("SELECT id, name FROM users WHERE role = 'user' AND is_active = 1 ORDER BY name ASC")->fetchAll();

$selectedBuildingId = (int)($_POST['building_id'] ?? $_GET['building_id'] ?? 0);

// PROSES SIMPAN JADWAL
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $building_id = (int) ($_POST['building_id'] ?? 0);
    $assigned_user_id = (int) ($_POST['assigned_user_id'] ?? 0);
    $scheduled_date = $_POST['scheduled_date'] ?? '';
    $title = trim($_POST['title'] ?? '');
    
    // Generate Nomor Inspeksi
    $inspection_number = 'INS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

    if ($building_id === 0 || $assigned_user_id === 0 || empty($scheduled_date)) {
        setFlash('danger', 'Bangunan, Petugas, dan Tanggal wajib diisi.');
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Buat record inspeksi
            $stmt = $pdo->prepare("INSERT INTO inspections (inspection_number, building_id, assigned_user_id, created_by, title, scheduled_date, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'scheduled', NOW())");
            $stmt->execute([$inspection_number, $building_id, $assigned_user_id, $_SESSION['user_id'], $title, $scheduled_date]);
            
            $inspection_id = $pdo->lastInsertId();

            // 2. Salin (Snapshot) checklist items ke inspection_details
            $stmtItems = $pdo->query("SELECT id FROM checklist_items WHERE is_active = 1");
            $items = $stmtItems->fetchAll();

            $stmtDetail = $pdo->prepare("INSERT INTO inspection_details (inspection_id, checklist_item_id, condition_status, created_at) VALUES (?, ?, 'not_checked', NOW())");
            foreach ($items as $item) {
                $stmtDetail->execute([$inspection_id, $item['id']]);
            }

            // 3. Catat log
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, 'CREATE', 'inspections', ?, ?, ?, NOW())");
            $stmtLog->execute([$_SESSION['user_id'], $inspection_id, "Admin " . currentUserName() . " membuat jadwal inspeksi $inspection_number", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

            $pdo->commit();
            setFlash('success', 'Jadwal inspeksi berhasil dibuat beserta seluruh checklist otomatis.');
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            setFlash('danger', 'Gagal membuat jadwal: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Buat Jadwal Inspeksi Baru';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold text-dark"><i class="bi bi-calendar-plus text-primary me-2"></i>Form Penjadwalan Inspeksi Baru</h5>
                <a href="index.php" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Bangunan Terdaftar <span class="text-danger">*</span></label>
                        <select name="building_id" class="form-select" required>
                            <option value="">-- Pilih Bangunan --</option>
                            <?php foreach ($buildings as $b): ?>
                                <option value="<?= $b['id'] ?>" <?= $selectedBuildingId === (int)$b['id'] ? 'selected' : '' ?>>
                                    [<?= htmlspecialchars($b['code']) ?>] <?= htmlspecialchars($b['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tugaskan Petugas Inspektur <span class="text-danger">*</span></label>
                        <select name="assigned_user_id" class="form-select" required>
                            <option value="">-- Pilih Petugas Inspektur --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>" <?= (($_POST['assigned_user_id'] ?? '') == $u['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Rencana Inspeksi <span class="text-danger">*</span></label>
                            <input type="date" name="scheduled_date" class="form-control" value="<?= htmlspecialchars($_POST['scheduled_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Judul / Keterangan Penugasan</label>
                            <input type="text" name="title" class="form-control" placeholder="Cth: Inspeksi Rutin Triwulan III" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="alert alert-info py-3 mt-4 small border-0 shadow-sm d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill text-primary fs-4 flex-shrink-0"></i>
                        <div>
                            <strong>Otomasi Sistem:</strong> Sistem akan otomatis menyalin seluruh Item Checklist aktif ke dalam lembar kerja inspeksi ini saat jadwal disimpan.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-calendar-check me-1"></i> Simpan & Jadwalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
