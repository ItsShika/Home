<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can manage galeri
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola galeri.';
    header('Location: dashboard.php');
    exit();
}

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Delete galeri
if ($action == 'delete' && $id) {
    // Get foto path first
    $stmt = $pdo->prepare("SELECT foto FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $galeri = $stmt->fetch();
    
    if ($galeri) {
        // Delete file
        if ($galeri['foto'] && file_exists(UPLOAD_PATH . $galeri['foto'])) {
            unlink(UPLOAD_PATH . $galeri['foto']);
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
        if ($stmt->execute([$id])) {
            $_SESSION['success'] = 'Galeri berhasil dihapus!';
            addLog($pdo, $_SESSION['admin_id'], 'delete', "Menghapus galeri ID: $id");
        } else {
            $_SESSION['error'] = 'Gagal menghapus galeri!';
        }
    }
    header('Location: manage-galeri.php');
    exit();
}

// Get all galeri
$stmt = $pdo->query("SELECT g.*, a.nama_lengkap as admin_nama, d.nama_divisi 
                     FROM galeri g 
                     LEFT JOIN admin a ON g.dibuat_oleh = a.id 
                     LEFT JOIN divisi d ON g.divisi_id = d.id 
                     ORDER BY g.dibuat_pada DESC");
$galeri_list = $stmt->fetchAll();

// Get divisi for filter
$divisi_list = getDivisi($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kelola Galeri - Admin Forkom Pemandu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0ea5e9",
                        "primary-soft": "#38bdf8",
                        "dark-bg": "#0f172a",
                        "dark-surface": "#1e293b",
                        "dark-surface-hover": "#334155",
                        "text-main": "#ffffff",
                        "text-muted": "#94a3b8",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-dark-bg text-text-muted font-display min-h-screen">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-full">
                <!-- Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Kelola Galeri</h1>
                        <p class="text-gray-400">Kelola foto dan video galeri kegiatan</p>
                    </div>
                    <a href="?action=add" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined">add</span>
                        Tambah Galeri
                    </a>
                </div>

                <!-- Messages -->
                <?php if(isset($_SESSION['success'])): ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-lg">
                    <div class="flex items-center gap-2 text-green-400">
                        <span class="material-symbols-outlined">check_circle</span>
                        <p><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                    <div class="flex items-center gap-2 text-red-400">
                        <span class="material-symbols-outlined">error</span>
                        <p><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Add/Edit Form -->
                <?php if($action == 'add' || $action == 'edit'): ?>
                    <?php
                    $galeri_data = [];
                    if ($action == 'edit' && $id) {
                        $stmt = $pdo->prepare("SELECT * FROM galeri WHERE id = ?");
                        $stmt->execute([$id]);
                        $galeri_data = $stmt->fetch();
                        if (!$galeri_data) {
                            $_SESSION['error'] = 'Galeri tidak ditemukan!';
                            header('Location: manage-galeri.php');
                            exit();
                        }
                    }
                    ?>
                    
                    <div class="bg-dark-surface rounded-xl border border-white/10 p-6 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-white">
                                <?php echo $action == 'add' ? 'Tambah Galeri Baru' : 'Edit Galeri'; ?>
                            </h2>
                            <a href="manage-galeri.php" class="text-sm text-gray-400 hover:text-white">Kembali</a>
                        </div>
                        
                        <form method="POST" action="galeri-process.php" enctype="multipart/form-data" class="space-y-6">
                            <input type="hidden" name="action" value="<?php echo $action; ?>">
                            <?php if($action == 'edit'): ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <?php endif; ?>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Judul *</label>
                                    <input type="text" name="judul" required 
                                           value="<?php echo $galeri_data['judul'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                                    <select name="kategori" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="foto" <?php echo isset($galeri_data['kategori']) && $galeri_data['kategori'] == 'foto' ? 'selected' : ''; ?>>Foto</option>
                                        <option value="video" <?php echo isset($galeri_data['kategori']) && $galeri_data['kategori'] == 'video' ? 'selected' : ''; ?>>Video</option>
                                        <option value="dokumentasi" <?php echo isset($galeri_data['kategori']) && $galeri_data['kategori'] == 'dokumentasi' ? 'selected' : ''; ?>>Dokumentasi</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Divisi</label>
                                    <select name="divisi_id" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="">Semua Divisi</option>
                                        <?php foreach($divisi_list as $divisi): ?>
                                        <option value="<?php echo $divisi['id']; ?>" 
                                            <?php echo isset($galeri_data['divisi_id']) && $galeri_data['divisi_id'] == $divisi['id'] ? 'selected' : ''; ?>>
                                            <?php echo $divisi['nama_divisi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Thumbnail (opsional)</label>
                                    <input type="file" name="thumbnail" accept="image/*"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <?php if(isset($galeri_data['thumbnail']) && $galeri_data['thumbnail']): ?>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-400 mb-2">Thumbnail saat ini:</p>
                                        <img src="<?php echo UPLOAD_URL . $galeri_data['thumbnail']; ?>" alt="Thumbnail" class="w-32 h-20 object-cover rounded-lg">
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                                <textarea name="deskripsi" rows="4" 
                                          class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $galeri_data['deskripsi'] ?? ''; ?></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Foto/File *</label>
                                <input type="file" name="foto" required accept="image/*,video/*"
                                       class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <?php if(isset($galeri_data['foto']) && $galeri_data['foto']): ?>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400 mb-2">File saat ini:</p>
                                    <?php if(strpos($galeri_data['foto'], '.mp4') !== false || strpos($galeri_data['foto'], '.mov') !== false): ?>
                                    <video src="<?php echo UPLOAD_URL . $galeri_data['foto']; ?>" controls class="w-64 h-36 rounded-lg"></video>
                                    <?php else: ?>
                                    <img src="<?php echo UPLOAD_URL . $galeri_data['foto']; ?>" alt="Foto" class="w-64 h-36 object-cover rounded-lg">
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <p class="text-xs text-gray-500 mt-2">* File maksimum 10MB, format: JPG, PNG, GIF, MP4, MOV</p>
                            </div>
                            
                            <div class="flex gap-4 pt-6 border-t border-white/10">
                                <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                                    <?php echo $action == 'add' ? 'Tambah Galeri' : 'Update Galeri'; ?>
                                </button>
                                <a href="manage-galeri.php" class="px-6 py-3 border border-white/20 hover:bg-white/5 text-white font-semibold rounded-lg transition-colors">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                
                <?php else: ?>
                
                <!-- Galeri Grid -->
                <?php if(count($galeri_list) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach($galeri_list as $g): ?>
                    <div class="bg-dark-surface rounded-xl border border-white/10 overflow-hidden group hover:border-primary/50 transition-colors">
                        <div class="relative aspect-video overflow-hidden bg-black">
                            <?php if($g['kategori'] == 'video'): ?>
                            <video src="<?php echo UPLOAD_URL . $g['foto']; ?>" 
                                   class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"></video>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="size-12 rounded-full bg-primary/80 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-white">play_arrow</span>
                                </div>
                            </div>
                            <?php else: ?>
                            <img src="<?php echo UPLOAD_URL . ($g['thumbnail'] ?: $g['foto']); ?>" 
                                 alt="<?php echo $g['judul']; ?>" 
                                 class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                            <?php endif; ?>
                            <div class="absolute top-3 right-3">
                                <span class="px-2 py-1 bg-black/60 text-xs font-medium text-white rounded">
                                    <?php echo ucfirst($g['kategori']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-white mb-2 line-clamp-1"><?php echo $g['judul']; ?></h3>
                            <p class="text-sm text-gray-400 mb-3 line-clamp-2"><?php echo $g['deskripsi']; ?></p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500"><?php echo $g['nama_divisi'] ?: 'Semua Divisi'; ?></p>
                                    <p class="text-xs text-gray-500"><?php echo date('d/m/Y', strtotime($g['dibuat_pada'])); ?></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="../galeri.php?view=<?php echo $g['id']; ?>" target="_blank"
                                       class="p-1.5 text-blue-400 hover:text-blue-300 hover:bg-white/5 rounded transition-colors"
                                       title="Lihat">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </a>
                                    <a href="?action=edit&id=<?php echo $g['id']; ?>" 
                                       class="p-1.5 text-green-400 hover:text-green-300 hover:bg-white/5 rounded transition-colors"
                                       title="Edit">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $g['id']; ?>" 
                                       onclick="return confirm('Yakin ingin menghapus galeri ini?')"
                                       class="p-1.5 text-red-400 hover:text-red-300 hover:bg-white/5 rounded transition-colors"
                                       title="Hapus">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-8 p-4 bg-dark-surface rounded-lg border border-white/10">
                    <p class="text-sm text-gray-400">
                        Total: <span class="font-semibold text-white"><?php echo count($galeri_list); ?></span> item galeri
                    </p>
                </div>
                
                <?php else: ?>
                <div class="text-center py-16 bg-dark-surface rounded-xl border border-white/10">
                    <div class="mb-4">
                        <span class="material-symbols-outlined text-6xl text-gray-600">photo_library</span>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Belum ada galeri</h3>
                    <p class="text-gray-400 mb-6">Mulai tambah foto dan video kegiatan</p>
                    <a href="?action=add" class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                        <span class="material-symbols-outlined">add</span>
                        Tambah Galeri Pertama
                    </a>
                </div>
                <?php endif; ?>
                
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>