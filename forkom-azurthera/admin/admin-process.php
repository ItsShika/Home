<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can process admin
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola admin.';
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: manage-admin.php');
    exit();
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;

if ($action == 'add') {
    // Check if username exists
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Username sudah digunakan!';
        header('Location: manage-admin.php?action=add');
        exit();
    }
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Email sudah digunakan!';
        header('Location: manage-admin.php?action=add');
        exit();
    }
    
    // Handle file upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_result = uploadFile($_FILES['foto']);
        if (isset($upload_result['filename'])) {
            $foto = $upload_result['filename'];
        }
    }
    
    // Hash password
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Insert new admin
    $stmt = $pdo->prepare("INSERT INTO admin (username, password, nama_lengkap, email, role, foto) VALUES (?, ?, ?, ?, ?, ?)");
    
    $success = $stmt->execute([
        $_POST['username'],
        $password_hash,
        $_POST['nama_lengkap'],
        $_POST['email'],
        $_POST['role'],
        $foto
    ]);
    
    if ($success) {
        $admin_id = $pdo->lastInsertId();
        addLog($pdo, $_SESSION['admin_id'], 'add', "Menambah admin: {$_POST['nama_lengkap']} (ID: $admin_id)");
        $_SESSION['success'] = 'Admin berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambah admin!';
        if ($foto && file_exists(UPLOAD_PATH . $foto)) {
            unlink(UPLOAD_PATH . $foto);
        }
    }
    
} elseif ($action == 'edit' && $id) {
    // Check if username exists (except current)
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ? AND id != ?");
    $stmt->execute([$_POST['username'], $id]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Username sudah digunakan!';
        header("Location: manage-admin.php?action=edit&id=$id");
        exit();
    }
    
    // Check if email exists (except current)
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE email = ? AND id != ?");
    $stmt->execute([$_POST['email'], $id]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Email sudah digunakan!';
        header("Location: manage-admin.php?action=edit&id=$id");
        exit();
    }
    
    // Get current data
    $stmt = $pdo->prepare("SELECT foto FROM admin WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch();
    
    // Handle file upload
    $foto = $current['foto'] ?? null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_result = uploadFile($_FILES['foto']);
        if (isset($upload_result['filename'])) {
            // Delete old photo if exists
            if ($foto && file_exists(UPLOAD_PATH . $foto)) {
                unlink(UPLOAD_PATH . $foto);
            }
            $foto = $upload_result['filename'];
        }
    }
    
    // Prepare SQL based on password change
    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE admin SET username = ?, password = ?, nama_lengkap = ?, email = ?, role = ?, foto = ? WHERE id = ?";
        $params = [
            $_POST['username'],
            $password_hash,
            $_POST['nama_lengkap'],
            $_POST['email'],
            $_POST['role'],
            $foto,
            $id
        ];
    } else {
        $sql = "UPDATE admin SET username = ?, nama_lengkap = ?, email = ?, role = ?, foto = ? WHERE id = ?";
        $params = [
            $_POST['username'],
            $_POST['nama_lengkap'],
            $_POST['email'],
            $_POST['role'],
            $foto,
            $id
        ];
    }
    
    // Update admin
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($params);
    
    if ($success) {
        addLog($pdo, $_SESSION['admin_id'], 'edit', "Mengedit admin: {$_POST['nama_lengkap']} (ID: $id)");
        $_SESSION['success'] = 'Admin berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui admin!';
    }
}

header('Location: manage-admin.php');
exit();
?>