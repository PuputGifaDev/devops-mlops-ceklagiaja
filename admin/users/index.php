<?php
require_once __DIR__ . '/../../config/app.php';
requireRole('admin');

$pageTitle = 'Manajemen Pengguna';
include __DIR__ . '/../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$roleFilter = $_GET['role'] ?? '';

$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($search !== '') {
    $query .= " AND (name LIKE :search OR username LIKE :search OR email LIKE :search)";
    $params['search'] = "%$search%";
}

if ($roleFilter !== '') {
    $query .= " AND role = :role";
    $params['role'] = $roleFilter;
}

$query .= " ORDER BY role ASC, name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Hitung total
$totalUsers = count($users);
$totalAdmins = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$totalInspectors = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manajemen Pengguna & Petugas</h4>
        <p class="text-muted small mb-0">Kelola akun administrator dan petugas inspektur lapangan.</p>
    </div>
    <a href="create.php" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-person-plus me-2"></i> Tambah Pengguna Baru
    </a>
</div>

<!-- Statistik Akun Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Total Administrator</div>
                <div class="fs-3 fw-bold text-dark"><?= $totalAdmins ?> Akun</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-info">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Total Petugas Inspektur</div>
                <div class="fs-3 fw-bold text-info"><?= $totalInspectors ?> Akun</div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Total Akun Aktif</div>
                <div class="fs-3 fw-bold text-success"><?= $totalUsers ?> Terdaftar</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nama, username, atau email..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select bg-light">
                    <option value="">Semua Peran (Role)</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Administrator</option>
                    <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>Petugas Inspektur (User)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <?php if ($search !== '' || $roleFilter !== ''): ?>
                    <a href="index.php" class="btn btn-outline-danger" title="Reset"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email & Kontak</th>
                        <th>Peran (Role)</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                                Tidak ada data pengguna yang sesuai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($u['name'] ?? '-') ?></div>
                                <small class="text-muted">Terdaftar: <?= date('d M Y', strtotime($u['created_at'])) ?></small>
                            </td>
                            <td class="font-monospace text-primary fw-medium small">@<?= htmlspecialchars($u['username'] ?? '-') ?></td>
                            <td>
                                <div><i class="bi bi-envelope text-muted me-1 small"></i><?= htmlspecialchars($u['email'] ?? '-') ?></div>
                                <small class="text-muted"><i class="bi bi-telephone text-muted me-1 small"></i><?= htmlspecialchars($u['phone'] ?: '-') ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?= $u['role'] === 'admin' ? 'dark' : 'info text-dark' ?> px-2 py-1">
                                    <i class="bi bi-<?= $u['role'] === 'admin' ? 'shield-lock' : 'person-badge' ?> me-1"></i>
                                    <?= strtoupper($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                        <i class="bi bi-check-circle me-1"></i>Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">
                                        <i class="bi bi-dash-circle me-1"></i>Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Pengguna">
                                    <i class="bi bi-pencil me-1"></i> Edit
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

<?php include __DIR__ . '/../../includes/footer.php'; ?>
