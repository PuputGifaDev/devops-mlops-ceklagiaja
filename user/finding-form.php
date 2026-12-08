<?php
require_once __DIR__ . '/../config/app.php';
requireRole('user');

$ins_id = (int)($_GET['inspection_id'] ?? 0);

// Validasi akses
$stmtCheck = $pdo->prepare("
    SELECT i.*, b.name AS building_name 
    FROM inspections i 
    JOIN buildings b ON b.id = i.building_id 
    WHERE i.id = ? AND i.assigned_user_id = ? AND i.status IN ('in_progress', 'revision', 'scheduled')
");
$stmtCheck->execute([$ins_id, $_SESSION['user_id']]);
$ins = $stmtCheck->fetch();

if (!$ins) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Akses ditolak atau form inspeksi sudah dikunci.</div><a href='schedules.php' class='btn btn-primary'>Kembali ke Jadwal</a></div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Ambil checklist items untuk dropdown opsional
$stmtDetails = $pdo->prepare("
    SELECT d.id, c.item_name, k.name AS category_name
    FROM inspection_details d
    JOIN checklist_items c ON c.id = d.checklist_item_id
    JOIN inspection_categories k ON k.id = c.category_id
    WHERE d.inspection_id = ?
    ORDER BY k.sort_order, c.sort_order
");
$stmtDetails->execute([$ins_id]);
$detailsList = $stmtDetails->fetchAll();

// PROSES SIMPAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $title = trim($_POST['title'] ?? '');
    $loc = trim($_POST['location_description'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $rec = trim($_POST['recommendation'] ?? '');
    $detailId = !empty($_POST['detail_id']) ? (int)$_POST['detail_id'] : null;

    if (empty($title) || empty($loc) || empty($desc)) {
        setFlash('danger', 'Judul, Lokasi Spesifik, dan Deskripsi Kerusakan wajib diisi.');
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO inspection_findings 
                (inspection_id, detail_id, title, location_description, description, priority, recommendation, follow_up_status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())
            ");
            $stmt->execute([$ins_id, $detailId, $title, $loc, $desc, $priority, $rec]);
            $findingId = $pdo->lastInsertId();

            // Handle Upload Foto
            $uploadDir = __DIR__ . '/../public/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!empty($_FILES['photos']['name'][0])) {
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                $totalFiles = count($_FILES['photos']['name']);

                for ($i = 0; $i < $totalFiles; $i++) {
                    if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                        $origName = $_FILES['photos']['name'][$i];
                        $tmpName = $_FILES['photos']['tmp_name'][$i];
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                        if (in_array($ext, $allowedExtensions)) {
                            $uniqueName = 'finding_' . $findingId . '_' . time() . '_' . $i . '.' . $ext;
                            $destination = $uploadDir . $uniqueName;

                            if (move_uploaded_file($tmpName, $destination)) {
                                $stmtPhoto = $pdo->prepare("
                                    INSERT INTO finding_photos 
                                    (finding_id, file_path, original_name, caption, uploaded_by, created_at) 
                                    VALUES (?, ?, ?, ?, ?, NOW())
                                ");
                                $stmtPhoto->execute([$findingId, $uniqueName, $origName, $title, $_SESSION['user_id']]);
                            }
                        }
                    }
                }
            }

            // Catat activity log
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, 'CREATE', 'inspection_findings', ?, ?, ?, NOW())");
            $stmtLog->execute([$_SESSION['user_id'], $findingId, "Petugas " . currentUserName() . " melaporkan temuan kerusakan: $title", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

            $pdo->commit();
            setFlash('success', 'Temuan kerusakan dan foto bukti berhasil disimpan.');
            header("Location: findings.php?inspection_id=$ins_id");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            setFlash('danger', 'Gagal menyimpan temuan: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Catat Temuan Kerusakan';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-camera-fill text-danger me-2"></i>Form Catat Temuan Kerusakan</h5>
                    <small class="text-muted">Bangunan: <b><?= esc($ins['building_name']) ?></b></small>
                </div>
                <a href="findings.php?inspection_id=<?= $ins_id ?>" class="btn btn-light border btn-sm">Batal</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Temuan Kerusakan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Cth: Retak Diagonal pada Balok Utama / Plafon Rembes Air" value="<?= esc($_POST['title'] ?? '') ?>" required>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lokasi Spesifik di Bangunan <span class="text-danger">*</span></label>
                            <input type="text" name="location_description" class="form-control" placeholder="Cth: Lantai 2, Sayap Barat, Depan Lab 201" value="<?= esc($_POST['location_description'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tingkat Prioritas Resiko <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="low" <?= (($_POST['priority'] ?? '') === 'low') ? 'selected' : '' ?>>Rendah (Low - Kosmetik / Minor)</option>
                                <option value="medium" <?= (($_POST['priority'] ?? 'medium') === 'medium') ? 'selected' : '' ?>>Sedang (Medium - Butuh Perbaikan Terjadwal)</option>
                                <option value="high" <?= (($_POST['priority'] ?? '') === 'high') ? 'selected' : '' ?>>Tinggi (High - Mengancam Fasilitas / Kelaikan)</option>
                                <option value="critical" <?= (($_POST['priority'] ?? '') === 'critical') ? 'selected' : '' ?>>Kritis (Critical - Bahaya Struktur & Keselamatan Jiwa)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tautkan ke Item Checklist (Opsional)</label>
                        <select name="detail_id" class="form-select">
                            <option value="">-- Tidak Ditautkan ke Checklist Tertentu --</option>
                            <?php foreach ($detailsList as $dl): ?>
                                <option value="<?= $dl['id'] ?>">[<?= esc($dl['category_name']) ?>] <?= esc($dl['item_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Kerusakan Terperinci <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan kondisi fisik kerusakan, panjang/lebar retakan, material yang rusak, atau gejala yang teramati..." required><?= esc($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Saran & Rekomendasi Perbaikan</label>
                        <textarea name="recommendation" class="form-control" rows="3" placeholder="Saran tindakan perbaikan yang dianjurkan (cth: Injeksi epoxy, perbaikan talang dak, penggantian kabel)..."><?= esc($_POST['recommendation'] ?? '') ?></textarea>
                    </div>

                    <!-- Upload Foto Dokumentasi -->
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-semibold d-flex justify-content-between">
                            <span><i class="bi bi-images text-primary me-1"></i> Upload Foto Dokumentasi Kerusakan</span>
                            <span class="small text-muted font-normal">Bisa pilih lebih dari 1 foto (JPG, PNG, WebP)</span>
                        </label>
                        <input type="file" name="photos[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                        <div class="form-text mt-1">Unggah foto jarak dekat (close-up) dan jarak pandang luas untuk memperjelas posisi kerusakan.</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="findings.php?inspection_id=<?= $ins_id ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Temuan & Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
