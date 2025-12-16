<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can manage pemandu
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola pemandu.';
    header('Location: dashboard.php');
    exit();
}

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Delete pemandu
if ($action == 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM pemandu WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = 'Pemandu berhasil dihapus!';
        addLog($pdo, $_SESSION['admin_id'], 'delete', "Menghapus pemandu ID: $id");
    } else {
        $_SESSION['error'] = 'Gagal menghapus pemandu!';
    }
    header('Location: manage-pemandu.php');
    exit();
}

// Get all pemandu with divisi
$stmt = $pdo->query("SELECT p.*, d.nama_divisi FROM pemandu p LEFT JOIN divisi d ON p.divisi_id = d.id ORDER BY p.dibuat_pada DESC");
$pemandu_list = $stmt->fetchAll();

// Get divisi for filter
$divisi_list = getDivisi($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kelola Pemandu - Admin Forkom Pemandu</title>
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
                        <h1 class="text-3xl font-bold text-white mb-2">Kelola Pemandu</h1>
                        <p class="text-gray-400">Kelola data pemandu dan informasi mereka</p>
                    </div>
                    <a href="?action=add" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined">add</span>
                        Tambah Pemandu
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
                    $pemandu_data = [];
                    if ($action == 'edit' && $id) {
                        $stmt = $pdo->prepare("SELECT * FROM pemandu WHERE id = ?");
                        $stmt->execute([$id]);
                        $pemandu_data = $stmt->fetch();
                        if (!$pemandu_data) {
                            $_SESSION['error'] = 'Pemandu tidak ditemukan!';
                            header('Location: manage-pemandu.php');
                            exit();
                        }
                    }
                    ?>
                    
                    <div class="bg-dark-surface rounded-xl border border-white/10 p-6 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-white">
                                <?php echo $action == 'add' ? 'Tambah Pemandu Baru' : 'Edit Pemandu'; ?>
                            </h2>
                            <a href="manage-pemandu.php" class="text-sm text-gray-400 hover:text-white">Kembali</a>
                        </div>
                        
                        <form method="POST" action="pemandu-process.php" enctype="multipart/form-data" class="space-y-6">
                            <input type="hidden" name="action" value="<?php echo $action; ?>">
                            <?php if($action == 'edit'): ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <?php endif; ?>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap *</label>
                                    <input type="text" name="nama_lengkap" required 
                                           value="<?php echo $pemandu_data['nama_lengkap'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Jabatan</label>
                                    <input type="text" name="jabatan" 
                                           value="<?php echo $pemandu_data['jabatan'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Divisi</label>
                                    <select name="divisi_id" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="">Pilih Divisi</option>
                                        <?php foreach($divisi_list as $divisi): ?>
                                        <option value="<?php echo $divisi['id']; ?>" 
                                            <?php echo isset($pemandu_data['divisi_id']) && $pemandu_data['divisi_id'] == $divisi['id'] ? 'selected' : ''; ?>>
                                            <?php echo $divisi['nama_divisi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                                    <select name="status" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="aktif" <?php echo isset($pemandu_data['status']) && $pemandu_data['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="nonaktif" <?php echo isset($pemandu_data['status']) && $pemandu_data['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                                    <input type="email" name="email" 
                                           value="<?php echo $pemandu_data['email'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Telepon</label>
                                    <input type="text" name="telepon" 
                                           value="<?php echo $pemandu_data['telepon'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                                <textarea name="deskripsi" rows="4" 
                                          class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $pemandu_data['deskripsi'] ?? ''; ?></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Keahlian (pisahkan dengan koma)</label>
                                <textarea name="keahlian" rows="2" 
                                          class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $pemandu_data['keahlian'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Pengalaman</label>
                                    <textarea name="pengalaman" rows="4" 
                                              class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $pemandu_data['pengalaman'] ?? ''; ?></textarea>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Pendidikan</label>
                                    <textarea name="pendidikan" rows="4" 
                                              class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $pemandu_data['pendidikan'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Prestasi</label>
                                <textarea name="prestasi" rows="3" 
                                          class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $pemandu_data['prestasi'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">LinkedIn URL</label>
                                    <input type="url" name="linkedin" 
                                           value="<?php echo $pemandu_data['linkedin'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Instagram URL</label>
                                    <input type="url" name="instagram" 
                                           value="<?php echo $pemandu_data['instagram'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Foto Profil</label>
                                <input type="file" name="foto" accept="image/*" 
                                       class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <?php if(isset($pemandu_data['foto']) && $pemandu_data['foto']): ?>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400 mb-2">Foto saat ini:</p>
                                    <img src="<?php echo UPLOAD_URL . $pemandu_data['foto']; ?>" alt="Foto" class="w-32 h-32 object-cover rounded-lg">
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex gap-4 pt-6 border-t border-white/10">
                                <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                                    <?php echo $action == 'add' ? 'Tambah Pemandu' : 'Update Pemandu'; ?>
                                </button>
                                <a href="manage-pemandu.php" class="px-6 py-3 border border-white/20 hover:bg-white/5 text-white font-semibold rounded-lg transition-colors">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                
                <?php else: ?>
                
                <!-- Pemandu List -->
                <div class="bg-dark-surface rounded-xl border border-white/10 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-black/30 border-b border-white/10">
                                <tr>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Nama</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Divisi</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Jabatan</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Status</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Tanggal</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php if(count($pemandu_list) > 0): ?>
                                    <?php foreach($pemandu_list as $p): ?>
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 rounded-full overflow-hidden flex-shrink-0">
                                                    <?php if($p['foto']): ?>
                                                    <img src="<?php echo UPLOAD_URL . $p['foto']; ?>" alt="<?php echo $p['nama_lengkap']; ?>" 
                                                         class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                    <div class="w-full h-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center">
                                                        <span class="text-sm font-bold text-white"><?php echo substr($p['nama_lengkap'], 0, 1); ?></span>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-white"><?php echo $p['nama_lengkap']; ?></p>
                                                    <p class="text-sm text-gray-400"><?php echo $p['email']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-primary/10 text-primary">
                                                <?php echo $p['nama_divisi'] ?? 'Umum'; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="text-gray-300"><?php echo $p['jabatan'] ?? '-'; ?></p>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium <?php echo $p['status'] == 'aktif' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'; ?>">
                                                <?php echo $p['status'] == 'aktif' ? 'Aktif' : 'Nonaktif'; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="text-sm text-gray-400"><?php echo date('d/m/Y', strtotime($p['dibuat_pada'])); ?></p>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <a href="?action=edit&id=<?php echo $p['id']; ?>" 
                                                   class="p-2 text-blue-400 hover:text-blue-300 hover:bg-white/5 rounded transition-colors"
                                                   title="Edit">
                                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                                </a>
                                                <a href="../pemandu-detail.php?id=<?php echo $p['id']; ?>" target="_blank"
                                                   class="p-2 text-green-400 hover:text-green-300 hover:bg-white/5 rounded transition-colors"
                                                   title="Lihat">
                                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                                </a>
                                                <a href="?action=delete&id=<?php echo $p['id']; ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus pemandu ini?')"
                                                   class="p-2 text-red-400 hover:text-red-300 hover:bg-white/5 rounded transition-colors"
                                                   title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-gray-600 mb-2">group</span>
                                            <p class="text-gray-400">Belum ada data pemandu</p>
                                            <a href="?action=add" class="mt-4 text-primary hover:text-primary/80">Tambah pemandu pertama</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if(count($pemandu_list) > 0): ?>
                    <div class="px-6 py-4 border-t border-white/10">
                        <p class="text-sm text-gray-400">
                            Total: <span class="font-semibold text-white"><?php echo count($pemandu_list); ?></span> pemandu
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>