<?php
session_start();

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'forkom_pemandu_db');

// URL dasar aplikasi
define('BASE_URL', 'http://localhost/forkom-azurthera/');

// Path upload
define('UPLOAD_PATH', dirname(dirname(__FILE__)) . '/uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');

// Koneksi database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi dasar
function getSettings($conn) {
    $stmt = $conn->query("SELECT * FROM pengaturan");
    $settings = [];
    while($row = $stmt->fetch()) {
        $settings[$row['nama_setting']] = $row['nilai_setting'];
    }
    return $settings;
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
}

function escape($data) {
    global $pdo;
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function uploadFile($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf']) {
    $target_dir = UPLOAD_PATH;
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['error' => 'Tipe file tidak diizinkan'];
    }
    
    if ($file["size"] > 5000000) { // 5MB
        return ['error' => 'File terlalu besar (max 5MB)'];
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['error' => 'Gagal mengupload file'];
    }
}
?>