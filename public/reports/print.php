<?php
require_once __DIR__ . '/../../config/app.php';

$id = (int) ($_GET['id'] ?? 0);
$building_id = (int) ($_GET['building_id'] ?? 0);

if ($id === 0 && $building_id === 0) {
    die('Silakan tentukan nomor inspeksi atau bangunan terlebih dahulu.');
}

// Cari inspeksi yang diminta
if ($id > 0) {
    $stmt = $pdo->prepare("
        SELECT i.*, 
               b.name AS building_name, 
               b.code AS building_code,
               b.address AS building_address, 
               b.city AS building_city,
               b.province AS building_province,
               b.building_type,
               b.floors,
               b.area_m2,
               b.construction_year,
               u.name AS inspector_name,
               rev.name AS reviewer_name
        FROM inspections i 
        JOIN buildings b ON b.id = i.building_id 
        JOIN users u ON u.id = i.assigned_user_id 
        LEFT JOIN users rev ON rev.id = i.created_by
        WHERE i.id = ? AND i.status = 'approved'
    ");
    $stmt->execute([$id]);
    $ins = $stmt->fetch();
} else {
    $stmt = $pdo->prepare("
        SELECT i.*, 
               b.name AS building_name, 
               b.code AS building_code,
               b.address AS building_address, 
               b.city AS building_city,
               b.province AS building_province,
               b.building_type,
               b.floors,
               b.area_m2,
               b.construction_year,
               u.name AS inspector_name,
               rev.name AS reviewer_name
        FROM inspections i 
        JOIN buildings b ON b.id = i.building_id 
        JOIN users u ON u.id = i.assigned_user_id 
        LEFT JOIN users rev ON rev.id = i.created_by
        WHERE i.building_id = ? AND i.status = 'approved'
        ORDER BY i.approved_at DESC
        LIMIT 1
    ");
    $stmt->execute([$building_id]);
    $ins = $stmt->fetch();
}

if (!$ins) {
    die('Tidak ada laporan inspeksi resmi yang disetujui untuk parameter yang dipilih.');
}

$insId = $ins['id'];

// Ambil checklist details
$stmtDetail = $pdo->prepare("
    SELECT d.*, c.item_name, k.name AS category_name 
    FROM inspection_details d 
    JOIN checklist_items c ON c.id = d.checklist_item_id 
    JOIN inspection_categories k ON k.id = c.category_id 
    WHERE d.inspection_id = ? 
    ORDER BY k.sort_order, c.sort_order
");
$stmtDetail->execute([$insId]);
$details = $stmtDetail->fetchAll();

// Ambil temuan
$stmtFindings = $pdo->prepare("
    SELECT f.*
    FROM inspection_findings f 
    WHERE f.inspection_id = ?
    ORDER BY CASE f.priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END
");
$stmtFindings->execute([$insId]);
$findings = $stmtFindings->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Publik Kelaikan Bangunan - <?= htmlspecialchars($ins['building_name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #f1f5f9;
            font-size: 13px;
        }
        .report-page {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 40px 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-radius: 8px;
        }
        .letterhead {
            border-bottom: 3px double #0f172a;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .letterhead-title {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .letterhead-subtitle {
            font-size: 12px;
            color: #475569;
            margin-bottom: 0;
        }
        .meta-table td {
            padding: 5px 8px;
            vertical-align: top;
        }
        .section-header {
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
            padding: 6px 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.05em;
            margin-top: 25px;
            margin-bottom: 12px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .table-data th, .table-data td {
            border: 1px solid #cbd5e1;
            padding: 6px 10px;
        }
        .table-data th {
            background-color: #f1f5f9;
            font-weight: 700;
        }
        .cat-row {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .signature-box {
            margin-top: 40px;
            page-break-inside: avoid;
        }
        @media print {
            body {
                background: #fff;
                margin: 0;
                padding: 0;
            }
            .report-page {
                box-shadow: none;
                margin: 0;
                padding: 10mm 15mm;
                max-width: 100%;
                border-radius: 0;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm 10mm;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi Cetak -->
    <div class="container text-center py-3 no-print">
        <button onclick="window.print()" class="btn btn-primary px-4 fw-bold me-2 shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Laporan / Simpan PDF
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-3">
            <i class="bi bi-x-circle me-1"></i> Tutup
        </button>
    </div>

    <div class="report-page">
        <!-- KOP LAPORAN RESMI -->
        <div class="letterhead d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-dark text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-building fs-2"></i>
                </div>
                <div>
                    <div class="letterhead-title">SISTEM INFORMASI KELAIKAN BANGUNAN</div>
                    <p class="letterhead-subtitle">Dokumen Verifikasi Keselamatan & Kelaikan Fungsi Gedung</p>
                    <small class="text-muted">Katalog Terbuka Informasi Bangunan Publik Terakreditasi</small>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-success px-3 py-2 fs-6">TERVERIFIKASI</span>
                <div class="small text-muted font-monospace mt-1"><?= htmlspecialchars($ins['inspection_number']) ?></div>
            </div>
        </div>

        <h4 class="text-center fw-bold text-uppercase mb-4" style="letter-spacing: 0.05em; text-decoration: underline;">
            LAPORAN KELAIKAN FUNGSI BANGUNAN GEDUNG
        </h4>

        <!-- IDENTITAS BANGUNAN & PEMERIKSAAN -->
        <div class="section-header">I. DATA BANGUNAN TERDAFTAR</div>
        <div class="row">
            <div class="col-6">
                <table class="meta-table w-100">
                    <tr>
                        <td width="38%" class="text-muted">Nama Bangunan</td>
                        <td width="5%">:</td>
                        <td class="fw-bold"><?= htmlspecialchars($ins['building_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kode Bangunan</td>
                        <td>:</td>
                        <td class="font-monospace"><?= htmlspecialchars($ins['building_code']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tipe Properti</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($ins['building_type'] ?: 'Umum') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($ins['building_address']) ?>, <?= htmlspecialchars($ins['building_city'] ?: 'Semarang') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tinggi / Luas</td>
                        <td>:</td>
                        <td><?= $ins['floors'] ? $ins['floors'] . ' Lantai' : '-' ?> / <?= $ins['area_m2'] ? number_format($ins['area_m2'], 0, ',', '.') . ' m²' : '-' ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-6">
                <table class="meta-table w-100">
                    <tr>
                        <td width="38%" class="text-muted">No. Sertifikasi</td>
                        <td width="5%">:</td>
                        <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($ins['inspection_number']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tgl. Pelaksanaan</td>
                        <td>:</td>
                        <td><?= date('d F Y', strtotime($ins['scheduled_date'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Petugas Inspektur</td>
                        <td>:</td>
                        <td class="fw-bold"><?= htmlspecialchars($ins['inspector_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Pengesahan</td>
                        <td>:</td>
                        <td class="text-success fw-bold">RESMI DISETUJUI</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tgl. Disahkan</td>
                        <td>:</td>
                        <td><?= date('d F Y H:i', strtotime($ins['approved_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- CATATAN KESIMPULAN UMUM -->
        <div class="section-header">II. CATATAN EVALUASI UMUM KELAIKAN</div>
        <div class="p-3 bg-light rounded border small">
            <?= nl2br(htmlspecialchars($ins['general_notes'] ?: 'Bangunan memenuhi standar kelaikan fisik dan keselamatan.')) ?>
        </div>

        <!-- HASIL CHECKLIST PEMERIKSAAN -->
        <div class="section-header">III. PARAMETER KELAIKAN FISIK (CHECKLIST)</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="45%">Elemen Bangunan</th>
                    <th width="20%">Kondisi</th>
                    <th width="30%">Keterangan Teknis</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $curCat = '';
                foreach ($details as $d): 
                    if ($curCat !== $d['category_name']):
                        $curCat = $d['category_name'];
                ?>
                    <tr class="cat-row">
                        <td colspan="4" class="text-uppercase py-1"><?= htmlspecialchars($curCat) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['item_name']) ?></td>
                    <td>
                        <?php 
                            $cSt = $d['condition_status'];
                            if ($cSt === 'good') echo '<span class="text-success fw-bold">✓ BAIK (Good)</span>';
                            elseif ($cSt === 'attention') echo '<span class="text-warning fw-bold">⚠ PERHATIAN</span>';
                            elseif ($cSt === 'damaged') echo '<span class="text-danger fw-bold">✗ RUSAK (Damaged)</span>';
                            else echo '<span class="text-muted">- Belum Dicek</span>';
                        ?>
                    </td>
                    <td><?= htmlspecialchars($d['notes'] ?: '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- TEMUAN KERUSAKAN -->
        <div class="section-header">IV. CATATAN KERUSAKAN & REKOMENDASI TINDAKAN</div>
        <?php if (empty($findings)): ?>
            <p class="small text-muted fst-italic">Kondisi bangunan prima, tidak terdapat kerusakan fisik mayor.</p>
        <?php else: ?>
            <table class="table-data mb-3">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Prioritas</th>
                        <th width="40%">Uraian Temuan Kerusakan</th>
                        <th width="40%">Rekomendasi Penanganan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $fNo = 1; foreach ($findings as $f): ?>
                        <tr>
                            <td class="text-center"><?= $fNo++ ?></td>
                            <td><b><?= strtoupper($f['priority']) ?></b></td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($f['title']) ?></div>
                                <small class="text-muted d-block">Lokasi: <?= htmlspecialchars($f['location_description']) ?></small>
                                <small><?= htmlspecialchars($f['description']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($f['recommendation'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- LEMBAR PENGESAHAN -->
        <div class="signature-box pt-4">
            <div class="row text-center">
                <div class="col-6">
                    <p class="mb-1 text-muted small">Inspektur Penilai Lapangan,</p>
                    <div style="height: 60px;"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($ins['inspector_name']) ?></p>
                    <small class="text-muted">Tenaga Ahli Kelaikan</small>
                </div>
                <div class="col-6">
                    <p class="mb-1 text-muted small">Semarang, <?= date('d F Y', strtotime($ins['approved_at'])) ?><br>Pejabat Pengesah Sistem,</p>
                    <div style="height: 60px;"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($ins['reviewer_name'] ?: 'Administrator Sistem') ?></p>
                    <small class="text-muted">Verifikator Kelaikan Gedung</small>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
