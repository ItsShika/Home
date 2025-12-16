<?php
require_once 'config.php';

// Fungsi untuk mendapatkan semua pengaturan
function getAllSettings($conn) {
    $stmt = $conn->query("SELECT * FROM pengaturan");
    return $stmt->fetchAll();
}

// Fungsi untuk mendapatkan pengaturan berdasarkan nama
function getSetting($conn, $name) {
    $stmt = $conn->prepare("SELECT nilai_setting FROM pengaturan WHERE nama_setting = ?");
    $stmt->execute([$name]);
    $result = $stmt->fetch();
    return $result ? $result['nilai_setting'] : null;
}

// Fungsi untuk update pengaturan
function updateSetting($conn, $name, $value) {
    $stmt = $conn->prepare("UPDATE pengaturan SET nilai_setting = ? WHERE nama_setting = ?");
    return $stmt->execute([$value, $name]);
}

// Fungsi untuk mendapatkan semua pemandu dengan filter
function getPemandu($conn, $divisi_id = null, $limit = null, $search = null) {
    $sql = "SELECT p.*, d.nama_divisi FROM pemandu p 
            LEFT JOIN divisi d ON p.divisi_id = d.id 
            WHERE p.status = 'aktif'";
    
    $params = [];
    
    if ($divisi_id) {
        $sql .= " AND p.divisi_id = ?";
        $params[] = $divisi_id;
    }
    
    if ($search) {
        $sql .= " AND (p.nama_lengkap LIKE ? OR p.jabatan LIKE ? OR p.keahlian LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    $sql .= " ORDER BY p.urutan ASC, p.nama_lengkap ASC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Fungsi untuk mendapatkan detail pemandu
function getPemanduDetail($conn, $id) {
    $stmt = $conn->prepare("SELECT p.*, d.nama_divisi, d.tahun_angkatan 
                           FROM pemandu p 
                           LEFT JOIN divisi d ON p.divisi_id = d.id 
                           WHERE p.id = ? AND p.status = 'aktif'");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Fungsi untuk mendapatkan semua divisi
function getDivisi($conn, $status = 'aktif') {
    $sql = "SELECT * FROM divisi";
    if ($status) {
        $sql .= " WHERE status = ?";
        $params = [$status];
    }
    $sql .= " ORDER BY urutan ASC, tahun_angkatan DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params ?? []);
    return $stmt->fetchAll();
}

// Fungsi untuk mendapatkan galeri
function getGaleri($conn, $limit = null, $kategori = null) {
    $sql = "SELECT g.*, a.nama_lengkap as admin_nama 
            FROM galeri g 
            LEFT JOIN admin a ON g.dibuat_oleh = a.id 
            WHERE 1=1";
    
    $params = [];
    
    if ($kategori) {
        $sql .= " AND g.kategori = ?";
        $params[] = $kategori;
    }
    
    $sql .= " ORDER BY g.dibuat_pada DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Fungsi untuk log aktivitas
function addLog($conn, $admin_id, $aksi, $keterangan = '') {
    $stmt = $conn->prepare("INSERT INTO logs (admin_id, aksi, keterangan, ip_address, user_agent) 
                           VALUES (?, ?, ?, ?, ?)");
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    return $stmt->execute([$admin_id, $aksi, $keterangan, $ip, $agent]);
}

// Fungsi untuk mendapatkan pagination
function getPagination($conn, $table, $per_page = 10, $where = '', $params = []) {
    $sql = "SELECT COUNT(*) as total FROM $table";
    if ($where) {
        $sql .= " WHERE $where";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    $total_pages = ceil($total / $per_page);
    
    return [
        'total' => $total,
        'per_page' => $per_page,
        'total_pages' => $total_pages
    ];
}
?>