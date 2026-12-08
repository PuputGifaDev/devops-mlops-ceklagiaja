<?php
require_once __DIR__ . '/../config/database.php';
<<<<<<< HEAD
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
=======
require_once __DIR__ . '/../config/app.php';
require_once __D<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

requireLogin();
verifyCsrf();

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $inspection_id = (int) ($_POST['inspection_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $location_description = trim($_POST['location_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $recommendation = trim($_POST['recommendation'] ?? '');
    $detail_id = !empty($_POST['detail_id']) ? (int)$_POST['detail_id'] : null;

    // Cek otorisasi (jika user, pastikan ini tugasnya)
    if (currentUserRole() === 'user') {
        $check = $pdo->prepare("SELECT assigned_user_id FROM inspections WHERE id = ?");
        $check->execute([$inspection_id]);
        $assigned = $check->fetchColumn();
        if ((int)$assigned !== currentUserId()) {
            die('Akses ditolak.');
        }
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO inspection_findings 
            (inspection_id, detail_id, title, location_description, description, priority, recommendation, follow_up_status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())
        ");
        $stmt->execute([$inspection_id, $detail_id, $title, $location_description, $description, $priority, $recommendation]);
        $findingId = $pdo->lastInsertId();

        // Handle File Photos Upload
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
                            $stmtPhoto->execute([$findingId, $uniqueName, $origName, $title, currentUserId()]);
                        }
                    }
                }
            }
        }

        // Catat activity log
        $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, 'CREATE', 'inspection_findings', ?, ?, ?, NOW())");
        $stmtLog->execute([currentUserId(), $findingId, currentUserName() . " mencatat temuan kerusakan: $title", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

        $pdo->commit();

        setFlash('success', 'Temuan kerusakan berhasil dicatat.');
        header('Location: ../user/findings.php?inspection_id=' . $inspection_id);
    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal mencatat temuan: ' . $e->getMessage());
        header('Location: ../user/finding-form.php?inspection_id=' . $inspection_id);
    }
    exit;
}
?>
IR__ . '/../includes/csrf.php';
>>>>>>> origin/main

requireLogin();
verifyCsrf();

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $inspection_id = (int) ($_POST['inspection_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $location_description = trim($_POST['location_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $recommendation = trim($_POST['recommendation'] ?? '');
    $detail_id = !empty($_POST['detail_id']) ? (int)$_POST['detail_id'] : null;

    // Cek otorisasi (jika user, pastikan ini tugasnya)
    if (currentUserRole() === 'user') {
        $check = $pdo->prepare("SELECT assigned_user_id FROM inspections WHERE id = ?");
        $check->execute([$inspection_id]);
        $assigned = $check->fetchColumn();
        if ((int)$assigned !== currentUserId()) {
            die('Akses ditolak.');
        }
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO inspection_findings 
            (inspection_id, detail_id, title, location_description, description, priority, recommendation, follow_up_status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())
        ");
        $stmt->execute([$inspection_id, $detail_id, $title, $location_description, $description, $priority, $recommendation]);
        $findingId = $pdo->lastInsertId();

        // Handle File Photos Upload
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
                            $stmtPhoto->execute([$findingId, $uniqueName, $origName, $title, currentUserId()]);
                        }
                    }
                }
            }
        }

        // Catat activity log
        $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at) VALUES (?, 'CREATE', 'inspection_findings', ?, ?, ?, NOW())");
        $stmtLog->execute([currentUserId(), $findingId, currentUserName() . " mencatat temuan kerusakan: $title", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);

        $pdo->commit();

        setFlash('success', 'Temuan kerusakan berhasil dicatat.');
        header('Location: ../user/findings.php?inspection_id=' . $inspection_id);
    } catch (PDOException $e) {
        $pdo->rollBack();
        setFlash('danger', 'Gagal mencatat temuan: ' . $e->getMessage());
        header('Location: ../user/finding-form.php?inspection_id=' . $inspection_id);
    }
    exit;
}
?>
