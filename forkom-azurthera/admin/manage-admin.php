<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can manage other admins
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat mengelola admin.';
    header('Location: dashboard.php');
    exit();
}

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Delete admin (cannot delete yourself)
if ($action == 'delete' && $id && $id != $_SESSION['admin_id']) {
    $stmt = $pdo->prepare("DELETE FROM admin WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = 'Admin berhasil dihapus!';
        addLog($pdo, $_SESSION['admin_id'], 'delete', "Menghapus admin ID: $id");
    } else {
        $_SESSION['error'] = 'Gagal menghapus admin!';
    }
    header('Location: manage-admin.php');
    exit();
}

// Get all admins
$stmt = $pdo->query("SELECT * FROM admin ORDER BY role DESC, dibuat_pada DESC");
$admin_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kelola Admin - Admin Forkom Pemandu</title>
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
                        <h1 class="text-3xl font-bold text-white mb-2">Kelola Admin</h1>
                        <p class="text-gray-400">Kelola akun administrator sistem</p>
                    </div>
                    <a href="?action=add" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined">add</span>
                        Tambah Admin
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
                    $admin_data = [];
                    if ($action == 'edit' && $id) {
                        $stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
                        $stmt->execute([$id]);
                        $admin_data = $stmt->fetch();
                        if (!$admin_data) {
                            $_SESSION['error'] = 'Admin tidak ditemukan!';
                            header('Location: manage-admin.php');
                            exit();
                        }
                    }
                    ?>
                    
                    <div class="bg-dark-surface rounded-xl border border-white/10 p-6 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-white">
                                <?php echo $action == 'add' ? 'Tambah Admin Baru' : 'Edit Admin'; ?>
                            </h2>
                            <a href="manage-admin.php" class="text-sm text-gray-400 hover:text-white">Kembali</a>
                        </div>
                        
                        <form method="POST" action="admin-process.php" enctype="multipart/form-data" class="space-y-6">
                            <input type="hidden" name="action" value="<?php echo $action; ?>">
                            <?php if($action == 'edit'): ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <?php endif; ?>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Username *</label>
                                    <input type="text" name="username" required 
                                           value="<?php echo $admin_data['username'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">
                                        Password <?php echo $action == 'add' ? '*' : '(kosongkan jika tidak diubah)'; ?>
                                    </label>
                                    <input type="password" name="password" <?php echo $action == 'add' ? 'required' : ''; ?>
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap *</label>
                                    <input type="text" name="nama_lengkap" required 
                                           value="<?php echo $admin_data['nama_lengkap'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                                    <input type="email" name="email" required 
                                           value="<?php echo $admin_data['email'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Role</label>
                                    <select name="role" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="admin" <?php echo isset($admin_data['role']) && $admin_data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        <option value="superadmin" <?php echo isset($admin_data['role']) && $admin_data['role'] == 'superadmin' ? 'selected' : ''; ?>>Super Admin</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Foto Profil</label>
                                    <input type="file" name="foto" accept="image/*" 
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <?php if(isset($admin_data['foto']) && $admin_data['foto']): ?>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-400 mb-2">Foto saat ini:</p>
                                        <img src="<?php echo UPLOAD_URL . $admin_data['foto']; ?>" alt="Foto" class="w-24 h-24 object-cover rounded-lg">
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="flex gap-4 pt-6 border-t border-white/10">
                                <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                                    <?php echo $action == 'add' ? 'Tambah Admin' : 'Update Admin'; ?>
                                </button>
                                <a href="manage-admin.php" class="px-6 py-3 border border-white/20 hover:bg-white/5 text-white font-semibold rounded-lg transition-colors">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                
                <?php else: ?>
                
                <!-- Admin List -->
                <div class="bg-dark-surface rounded-xl border border-white/10 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-black/30 border-b border-white/10">
                                <tr>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Admin</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Username</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Email</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Role</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Terakhir Login</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php if(count($admin_list) > 0): ?>
                                    <?php foreach($admin_list as $admin): ?>
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 rounded-full overflow-hidden flex-shrink-0">
                                                    <?php if($admin['foto']): ?>
                                                    <img src="<?php echo UPLOAD_URL . $admin['foto']; ?>" alt="<?php echo $admin['nama_lengkap']; ?>" 
                                                         class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                    <div class="w-full h-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center">
                                                        <span class="text-sm font-bold text-white"><?php echo substr($admin['nama_lengkap'], 0, 1); ?></span>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-white"><?php echo $admin['nama_lengkap']; ?></p>
                                                    <p class="text-sm text-gray-400">ID: <?php echo $admin['id']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <code class="text-sm text-gray-300"><?php echo $admin['username']; ?></code>
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="text-gray-300"><?php echo $admin['email']; ?></p>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium <?php echo $admin['role'] == 'superadmin' ? 'bg-purple-500/10 text-purple-400' : 'bg-blue-500/10 text-blue-400'; ?>">
                                                <?php echo $admin['role'] == 'superadmin' ? 'Super Admin' : 'Admin'; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="text-sm text-gray-400">
                                                <?php echo $admin['terakhir_login'] ? date('d/m/Y H:i', strtotime($admin['terakhir_login'])) : 'Belum pernah'; ?>
                                            </p>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <a href="?action=edit&id=<?php echo $admin['id']; ?>" 
                                                   class="p-2 text-blue-400 hover:text-blue-300 hover:bg-white/5 rounded transition-colors"
                                                   title="Edit">
                                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                                </a>
                                                <?php if($admin['id'] != $_SESSION['admin_id']): ?>
                                                <a href="?action=delete&id=<?php echo $admin['id']; ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus admin ini?')"
                                                   class="p-2 text-red-400 hover:text-red-300 hover:bg-white/5 rounded transition-colors"
                                                   title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </a>
                                                <?php else: ?>
                                                <span class="p-2 text-gray-600 cursor-not-allowed" title="Tidak dapat menghapus diri sendiri">
                                                    <span class="material-symbols-outlined text-[20px]">block</span>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-gray-600 mb-2">admin_panel_settings</span>
                                            <p class="text-gray-400">Belum ada data admin</p>
                                            <a href="?action=add" class="mt-4 text-primary hover:text-primary/80">Tambah admin pertama</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if(count($admin_list) > 0): ?>
                    <div class="px-6 py-4 border-t border-white/10">
                        <p class="text-sm text-gray-400">
                            Total: <span class="font-semibold text-white"><?php echo count($admin_list); ?></span> admin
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