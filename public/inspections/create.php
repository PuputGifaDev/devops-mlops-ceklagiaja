<?php
require_once __DIR__ . '/../../config/app.php';

$pageTitle = 'Form Pelaporan Kerusakan Bangunan Publik';

$selectedBuildingId = (int)($_GET['building_id'] ?? $_POST['building_id'] ?? 0);

// PROSES PENGIRIMAN LAPORAN PUBLIK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $building_id = (int) ($_POST['building_id'] ?? 0);
    $reporter_name = trim($_POST['reporter_name'] ?? '');
    $reporter_contact = trim($_POST['reporter_contact'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location_description'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';

    if ($building_id === 0 || empty($title) || empty($location) || empty($desc)) {
        setFlash('danger', 'Bangunan, Judul Laporan, Lokasi Spesifik, dan Deskripsi wajib diisi.');
        header('Location: create.php' . ($building_id ? '?building_id=' . $building_id : ''));
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Cari admin penerima penugasan
        $adminId = (int)$pdo->query("SELECT id FROM users WHERE role = 'admin' AND is_active = 1 LIMIT 1")->fetchColumn() ?: 1;

        // Generate nomor laporan unik
        $inspection_number = 'PUB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $reportTitle = 'Laporan Publik: ' . $title;
        
        $generalNotes = "Laporan masyarakat masuk melalui Portal Publik.\n";
        $generalNotes .= "Nama Pelapor: " . ($reporter_name ?: 'Warga / Anonim') . "\n";
        if ($reporter_contact) $generalNotes .= "Kontak Pelapor: " . $reporter_contact . "\n";
        $generalNotes .= "Waktu Lapor: " . date('d F Y H:i:s') . "\n";

        // 1. Buat record di inspections dengan status 'pending_review'
        $stmtIns = $pdo->prepare("
            INSERT INTO inspections 
            (inspection_number, building_id, assigned_user_id, created_by, title, inspection_type, scheduled_date, started_at, submitted_at, status, general_notes, created_at) 
            VALUES (?, ?, ?, ?, ?, 'Laporan Publik', CURDATE(), NOW(), NOW(), 'pending_review', ?, NOW())
        ");
        $stmtIns->execute([$inspection_number, $building_id, $adminId, $adminId, $reportTitle, $generalNotes]);
        $inspection_id = $pdo->lastInsertId();

        // 2. Simpan sebagai temuan di inspection_findings
        $stmtFind = $pdo->prepare("
            INSERT INTO inspection_findings 
            (inspection_id, title, location_description, description, priority, recommendation, follow_up_status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'Menunggu verifikasi lapangan dari teknisi/admin.', 'open', NOW())
        ");
        $stmtFind->execute([$inspection_id, $title, $location, $desc, $priority]);
        $finding_id = $pdo->lastInsertId();

        // 3. Handle upload foto
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadedCount = 0;
        if (!empty($_FILES['photos']['name'][0])) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $totalFiles = count($_FILES['photos']['name']);

            for ($i = 0; $i < $totalFiles; $i++) {
                if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                    $origName = $_FILES['photos']['name'][$i];
                    $tmpName = $_FILES['photos']['tmp_name'][$i];
                    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                    if (in_array($ext, $allowedExtensions)) {
                        $uniqueName = 'public_' . $finding_id . '_' . time() . '_' . $i . '.' . $ext;
                        $destination = $uploadDir . $uniqueName;

                        if (move_uploaded_file($tmpName, $destination)) {
                            $stmtPhoto = $pdo->prepare("
                                INSERT INTO finding_photos 
                                (finding_id, file_path, original_name, caption, uploaded_by, created_at) 
                                VALUES (?, ?, ?, ?, NULL, NOW())
                            ");
                            $caption = $reporter_name ? "Foto dari pelapor: $reporter_name" : "Foto dokumentasi masyarakat";
                            $stmtPhoto->execute([$finding_id, $uniqueName, $origName, $caption]);
                            $uploadedCount++;
                        }
                    }
                }
            }
        }

        // 4. Catat activity log
        $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (NULL, 'CREATE', 'inspections', ?, ?, ?, NOW())");
        $logText = "Masyarakat (" . ($reporter_name ?: 'Anonim') . ") mengirim laporan kerusakan: '$title' dengan $uploadedCount foto.";
        $stmtLog->execute([$inspection_id, $logText, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

        $pdo->commit();
        setFlash('success', "Terima kasih! Laporan kerusakan Anda berhasil dikirim dengan kode registrasi <strong>$inspection_number</strong> ($uploadedCount foto terunggah). Petugas pengawas gedung akan segera memverifikasi laporan ini.");
        header('Location: list.php');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal mengirim laporan: ' . $e->getMessage());
        header('Location: create.php' . ($building_id ? '?building_id=' . $building_id : ''));
        exit;
    }
}

// Ambil daftar gedung aktif
$buildings = $pdo->query("SELECT id, name, code, building_type, address FROM buildings WHERE status = 'active' ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">
    <style>
        .photo-preview-item {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
        }
    </style>
</head>
<body class="bg-body-tertiary">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3" style="background-color: #0f172a !important;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>public/buildings/index.php">
                <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-building"></i>
                </span>
                <span>CeklagiAja</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="list.php" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-list-columns-reverse me-1"></i> Lihat Daftar Laporan
                </a>
                <a href="<?= BASE_URL ?>login.php" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-megaphone-fill fs-2"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-dark mb-1">Form Pengaduan Kerusakan Gedung</h3>
                            <p class="text-muted small mb-0">Partisipasi masyarakat dalam menjaga keselamatan dan kelaikan fasilitas gedung.</p>
                        </div>
                    </div>

                    <?php displayFlash(); ?>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                        <!-- Pilihan Gedung -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Pilih Bangunan / Gedung <span class="text-danger">*</span></label>
                            <select name="building_id" class="form-select form-select-lg" required>
                                <option value="">-- Pilih Bangunan yang Dilaporkan --</option>
                                <?php foreach ($buildings as $b): ?>
                                    <option value="<?= $b['id'] ?>" <?= $selectedBuildingId === (int)$b['id'] ? 'selected' : '' ?>>
                                        [<?= esc($b['code']) ?>] <?= esc($b['name']) ?> — <?= esc($b['address']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Pilih salah satu gedung yang terdaftar dalam sistem pengawasan kami.</div>
                        </div>

                        <!-- Data Pelapor (Opsional) -->
                        <div class="row g-3 mb-4 p-3 bg-light rounded-3 border">
                            <div class="col-12">
                                <span class="small fw-bold text-secondary text-uppercase d-block mb-1">
                                    <i class="bi bi-person-circle me-1"></i> Identitas Pelapor (Opsional)
                                </span>
                                <small class="text-muted d-block mb-2">Boleh dikosongkan jika Anda ingin melapor secara anonim.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Nama Anda / Inisial</label>
                                <input type="text" name="reporter_name" class="form-control" placeholder="Cth: Budi Pratama / Mahasiswa / Staf" value="<?= esc($_POST['reporter_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Nomor WhatsApp / Email</label>
                                <input type="text" name="reporter_contact" class="form-control" placeholder="Cth: 0812xxxxxxxx / email@contoh.com" value="<?= esc($_POST['reporter_contact'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Rincian Kerusakan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Judul Laporan Kerusakan <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Cth: Plafon Rusak Akibat Bocor / Retak Kolom Lantai 2" value="<?= esc($_POST['title'] ?? '') ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold text-dark">Lokasi Spesifik di Gedung <span class="text-danger">*</span></label>
                                <input type="text" name="location_description" class="form-control" placeholder="Cth: Lantai 3, Sayap Timur, Depan Ruang Kuliah 304" value="<?= esc($_POST['location_description'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-dark">Tingkat Urgensi Kerusakan</label>
                                <select name="priority" class="form-select">
                                    <option value="low">Rendah (Kerusakan Estetika)</option>
                                    <option value="medium" selected>Sedang (Perlu Perbaikan Rutin)</option>
                                    <option value="high">Tinggi (Mengganggu Operasional)</option>
                                    <option value="critical">Kritis (Bahaya Keselamatan Jiwa)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Deskripsi Detail Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan apa yang Anda lihat (cth: ada rembesan air yang menyebabkan gipsum plafon basah dan rawan runtuh, atau ada retakan selebar 2 cm pada dinding)..." required><?= esc($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <!-- Upload Foto Kerusakan (DENGAN FOTO) -->
                        <div class="mb-4 p-4 rounded-3 border bg-white shadow-sm" style="border: 2px dashed #cbd5e1 !important;">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between align-items-center mb-1">
                                <span><i class="bi bi-camera-fill text-primary me-2"></i>Upload Foto Bukti Kerusakan</span>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">Maks. 5 Foto</span>
                            </label>
                            <p class="small text-muted mb-3">Foto membantu petugas inspeksi mengidentifikasi lokasi dan tingkat keparahan dengan cepat. Format yang didukung: JPG, JPEG, PNG, WebP.</p>
                            
                            <input type="file" id="photoInput" name="photos[]" class="form-control mb-3" multiple accept="image/jpeg,image/png,image/webp">
                            
                            <!-- Container Preview Foto -->
                            <div id="previewContainer" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <div class="d-grid gap-2 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm py-3">
                                <i class="bi bi-send-fill me-2"></i>Kirim Laporan Kerusakan Sekarang
                            </button>
                            <a href="<?= BASE_URL ?>public/buildings/index.php" class="btn btn-outline-secondary py-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5 text-center text-white-50 small" style="background-color: #0f172a !important;">
        <div class="container">
            &copy; <?= date('Y') ?> <?= APP_NAME ?>. Sistem Pengaduan & Inspeksi Kelaikan Bangunan.
        </div>
    </footer>

    <script>
    // Live preview thumbnail sebelum upload
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const container = document.getElementById('previewContainer');
        container.innerHTML = '';
        const files = e.target.files;
        
        if (files) {
            Array.from(files).forEach((file, index) => {
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        const img = document.createElement('img');
                        img.src = evt.target.result;
                        img.className = 'photo-preview-item shadow-sm';
                        img.title = file.name;
                        container.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
