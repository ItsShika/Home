<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can process pemandu
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola pemandu.';
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: manage-pemandu.php');
    exit();
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;

if ($action == 'add') {
    // Handle file upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_result = uploadFile($_FILES['foto']);
        if (isset($upload_result['filename'])) {
            $foto = $upload_result['filename'];
        } else {
            $_SESSION['error'] = $upload_result['error'] ?? 'Gagal upload foto';
            header('Location: manage-pemandu.php?action=add');
            exit();
        }
    }
    
    // Insert new pemandu
    $stmt = $pdo->prepare("INSERT INTO pemandu (divisi_id, nama_lengkap, jabatan, email, telepon, deskripsi, foto, keahlian, pengalaman, pendidikan, prestasi, linkedin, instagram, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $divisi_id = !empty($_POST['divisi_id']) ? $_POST['divisi_id'] : null;
    $success = $stmt->execute([
        $divisi_id,
        $_POST['nama_lengkap'],
        $_POST['jabatan'] ?? null,
        $_POST['email'] ?? null,
        $_POST['telepon'] ?? null,
        $_POST['deskripsi'] ?? null,
        $foto,
        $_POST['keahlian'] ?? null,
        $_POST['pengalaman'] ?? null,
        $_POST['pendidikan'] ?? null,
        $_POST['prestasi'] ?? null,
        $_POST['linkedin'] ?? null,
        $_POST['instagram'] ?? null,
        $_POST['status'] ?? 'aktif'
    ]);
    
    if ($success) {
        $pemandu_id = $pdo->lastInsertId();
        addLog($pdo, $_SESSION['admin_id'], 'add', "Menambah pemandu: {$_POST['nama_lengkap']} (ID: $pemandu_id)");
        $_SESSION['success'] = 'Pemandu berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambah pemandu!';
    }
    
} elseif ($action == 'edit' && $id) {
    // Get current data
    $stmt = $pdo->prepare("SELECT foto FROM pemandu WHERE id = ?");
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
        } else {
            $_SESSION['error'] = $upload_result['error'] ?? 'Gagal upload foto';
            header("Location: manage-pemandu.php?action=edit&id=$id");
            exit();
        }
    }
    
    // Update pemandu
    $stmt = $pdo->prepare("UPDATE pemandu SET divisi_id = ?, nama_lengkap = ?, jabatan = ?, email = ?, telepon = ?, deskripsi = ?, foto = ?, keahlian = ?, pengalaman = ?, pendidikan = ?, prestasi = ?, linkedin = ?, instagram = ?, status = ? WHERE id = ?");
    
    $divisi_id = !empty($_POST['divisi_id']) ? $_POST['divisi_id'] : null;
    $success = $stmt->execute([
        $divisi_id,
        $_POST['nama_lengkap'],
        $_POST['jabatan'] ?? null,
        $_POST['email'] ?? null,
        $_POST['telepon'] ?? null,
        $_POST['deskripsi'] ?? null,
        $foto,
        $_POST['keahlian'] ?? null,
        $_POST['pengalaman'] ?? null,
        $_POST['pendidikan'] ?? null,
        $_POST['prestasi'] ?? null,
        $_POST['linkedin'] ?? null,
        $_POST['instagram'] ?? null,
        $_POST['status'] ?? 'aktif',
        $id
    ]);
    
    if ($success) {
        addLog($pdo, $_SESSION['admin_id'], 'edit', "Mengedit pemandu: {$_POST['nama_lengkap']} (ID: $id)");
        $_SESSION['success'] = 'Pemandu berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui pemandu!';
    }
}

header('Location: manage-pemandu.php');
exit();
?>