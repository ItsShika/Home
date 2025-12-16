<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can process galeri
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola galeri.';
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: manage-galeri.php');
    exit();
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;

if ($action == 'add') {
    // Handle main file upload
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
        $_SESSION['error'] = 'File wajib diupload!';
        header('Location: manage-galeri.php?action=add');
        exit();
    }
    
    $upload_result = uploadFile($_FILES['foto'], ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov']);
    if (!isset($upload_result['filename'])) {
        $_SESSION['error'] = $upload_result['error'] ?? 'Gagal upload file!';
        header('Location: manage-galeri.php?action=add');
        exit();
    }
    $foto = $upload_result['filename'];
    
    // Handle thumbnail upload
    $thumbnail = null;
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $thumb_result = uploadFile($_FILES['thumbnail'], ['jpg', 'jpeg', 'png', 'gif']);
        if (isset($thumb_result['filename'])) {
            $thumbnail = $thumb_result['filename'];
        }
    }
    
    // Insert new galeri
    $stmt = $pdo->prepare("INSERT INTO galeri (judul, deskripsi, foto, thumbnail, kategori, divisi_id, dibuat_oleh) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $divisi_id = !empty($_POST['divisi_id']) ? $_POST['divisi_id'] : null;
    $success = $stmt->execute([
        $_POST['judul'],
        $_POST['deskripsi'] ?? null,
        $foto,
        $thumbnail,
        $_POST['kategori'] ?? 'foto',
        $divisi_id,
        $_SESSION['admin_id']
    ]);
    
    if ($success) {
        $galeri_id = $pdo->lastInsertId();
        addLog($pdo, $_SESSION['admin_id'], 'add', "Menambah galeri: {$_POST['judul']} (ID: $galeri_id)");
        $_SESSION['success'] = 'Galeri berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambah galeri!';
        // Delete uploaded files if database failed
        if (file_exists(UPLOAD_PATH . $foto)) unlink(UPLOAD_PATH . $foto);
        if ($thumbnail && file_exists(UPLOAD_PATH . $thumbnail)) unlink(UPLOAD_PATH . $thumbnail);
    }
    
} elseif ($action == 'edit' && $id) {
    // Get current data
    $stmt = $pdo->prepare("SELECT foto, thumbnail FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch();
    
    // Handle main file upload
    $foto = $current['foto'] ?? null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_result = uploadFile($_FILES['foto'], ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov']);
        if (isset($upload_result['filename'])) {
            // Delete old file if exists
            if ($foto && file_exists(UPLOAD_PATH . $foto)) {
                unlink(UPLOAD_PATH . $foto);
            }
            $foto = $upload_result['filename'];
        } else {
            $_SESSION['error'] = $upload_result['error'] ?? 'Gagal upload file!';
            header("Location: manage-galeri.php?action=edit&id=$id");
            exit();
        }
    }
    
    // Handle thumbnail upload
    $thumbnail = $current['thumbnail'] ?? null;
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $thumb_result = uploadFile($_FILES['thumbnail'], ['jpg', 'jpeg', 'png', 'gif']);
        if (isset($thumb_result['filename'])) {
            // Delete old thumbnail if exists
            if ($thumbnail && file_exists(UPLOAD_PATH . $thumbnail)) {
                unlink(UPLOAD_PATH . $thumbnail);
            }
            $thumbnail = $thumb_result['filename'];
        }
    }
    
    // Update galeri
    $stmt = $pdo->prepare("UPDATE galeri SET judul = ?, deskripsi = ?, foto = ?, thumbnail = ?, kategori = ?, divisi_id = ? WHERE id = ?");
    
    $divisi_id = !empty($_POST['divisi_id']) ? $_POST['divisi_id'] : null;
    $success = $stmt->execute([
        $_POST['judul'],
        $_POST['deskripsi'] ?? null,
        $foto,
        $thumbnail,
        $_POST['kategori'] ?? 'foto',
        $divisi_id,
        $id
    ]);
    
    if ($success) {
        addLog($pdo, $_SESSION['admin_id'], 'edit', "Mengedit galeri: {$_POST['judul']} (ID: $id)");
        $_SESSION['success'] = 'Galeri berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui galeri!';
    }
}

header('Location: manage-galeri.php');
exit();
?>