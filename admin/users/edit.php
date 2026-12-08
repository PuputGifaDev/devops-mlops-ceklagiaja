<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $is_active = (int) ($_POST['is_active'] ?? 1);
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email)) {
        setFlash('danger', 'Nama dan Email wajib diisi.');
    } else {
        try {
            // Update dasar
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $email, $role, $is_active, $id]);

            // Update password JIKA diisi
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmtPass = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $stmtPass->execute([$hash, $id]);
            }

            setFlash('success', 'Data pengguna berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal memperbarui pengguna.');
        }
    }
}

// AMBIL DATA
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='alert alert-danger'>Data pengguna tidak ditemukan.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageTitle = 'Edit Pengguna';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Form Edit Pengguna</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <?php $roleVal = $_POST['role'] ?? $user['role']; ?>
                            <select name="role" class="form-select" required>
                                <option value="user" <?= $roleVal === 'user' ? 'selected' : '' ?>>Petugas Inspeksi (User)</option>
                                <option value="admin" <?= $roleVal === 'admin' ? 'selected' : '' ?>>Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control font-monospace bg-light" value="<?= htmlspecialchars($user['username']) ?>" readonly>
                            <div class="form-text">Username tidak dapat diubah.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Ganti Password (Opsional)</label>
                            <input type="password" name="password" class="form-control" minlength="6">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengubah password.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Akun</label>
                            <?php $activeVal = $_POST['is_active'] ?? $user['is_active']; ?>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= $activeVal == 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= $activeVal == 0 ? 'selected' : '' ?>>Nonaktifkan Akun</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>