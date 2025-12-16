<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

$admin_id = $_SESSION['admin_id'];

// Get current admin data
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

if (!$admin) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}

// Handle form submission
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        // Update profile info
        $nama_lengkap = $_POST['nama_lengkap'];
        $email = $_POST['email'];
        
        // Handle file upload
        $foto = $admin['foto'];
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_result = uploadFile($_FILES['foto']);
            if (isset($upload_result['filename'])) {
                // Delete old photo if exists
                if ($foto && file_exists(UPLOAD_PATH . $foto)) {
                    unlink(UPLOAD_PATH . $foto);
                }
                $foto = $upload_result['filename'];
            } else {
                $error_msg = $upload_result['error'] ?? 'Gagal upload foto!';
            }
        }
        
        // Check if email exists (except current)
        $stmt = $pdo->prepare("SELECT id FROM admin WHERE email = ? AND id != ?");
        $stmt->execute([$email, $admin_id]);
        if ($stmt->fetch()) {
            $error_msg = 'Email sudah digunakan oleh admin lain!';
        } else {
            $stmt = $pdo->prepare("UPDATE admin SET nama_lengkap = ?, email = ?, foto = ? WHERE id = ?");
            if ($stmt->execute([$nama_lengkap, $email, $foto, $admin_id])) {
                $_SESSION['admin_nama'] = $nama_lengkap;
                $success_msg = 'Profil berhasil diperbarui!';
                addLog($pdo, $admin_id, 'update', 'Memperbarui profil admin');
            } else {
                $error_msg = 'Gagal memperbarui profil!';
            }
        }
        
    } elseif (isset($_POST['change_password'])) {
        // Change password
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Verify current password
        if (!password_verify($current_password, $admin['password'])) {
            $error_msg = 'Password saat ini salah!';
        } elseif ($new_password != $confirm_password) {
            $error_msg = 'Password baru tidak cocok!';
        } elseif (strlen($new_password) < 6) {
            $error_msg = 'Password baru minimal 6 karakter!';
        } else {
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE id = ?");
            if ($stmt->execute([$password_hash, $admin_id])) {
                $success_msg = 'Password berhasil diubah!';
                addLog($pdo, $admin_id, 'update', 'Mengubah password admin');
            } else {
                $error_msg = 'Gagal mengubah password!';
            }
        }
    }
    
    // Refresh admin data
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
    $stmt->execute([$admin_id]);
    $admin = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Profil Saya - Admin Forkom Pemandu</title>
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
            <div class="max-w-4xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Profil Saya</h1>
                    <p class="text-gray-400">Kelola informasi profil dan akun Anda</p>
                </div>

                <!-- Messages -->
                <?php if($success_msg): ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-lg">
                    <div class="flex items-center gap-2 text-green-400">
                        <span class="material-symbols-outlined">check_circle</span>
                        <p><?php echo $success_msg; ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($error_msg): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                    <div class="flex items-center gap-2 text-red-400">
                        <span class="material-symbols-outlined">error</span>
                        <p><?php echo $error_msg; ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Profile Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6 sticky top-24">
                            <div class="text-center mb-6">
                                <div class="relative inline-block mb-4">
                                    <div class="size-32 rounded-full overflow-hidden mx-auto border-4 border-white/10">
                                        <?php if($admin['foto']): ?>
                                        <img src="<?php echo UPLOAD_URL . $admin['foto']; ?>" alt="<?php echo $admin['nama_lengkap']; ?>" 
                                             class="w-full h-full object-cover">
                                        <?php else: ?>
                                        <div class="w-full h-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center">
                                            <span class="text-3xl font-bold text-white"><?php echo substr($admin['nama_lengkap'], 0, 1); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-1"><?php echo $admin['nama_lengkap']; ?></h3>
                                <p class="text-gray-400"><?php echo ucfirst($admin['role']); ?></p>
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-white/5">
                                    <span class="material-symbols-outlined text-gray-400">person</span>
                                    <div>
                                        <p class="text-sm text-gray-400">Username</p>
                                        <p class="text-white font-medium"><?php echo $admin['username']; ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-white/5">
                                    <span class="material-symbols-outlined text-gray-400">mail</span>
                                    <div>
                                        <p class="text-sm text-gray-400">Email</p>
                                        <p class="text-white font-medium"><?php echo $admin['email']; ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-white/5">
                                    <span class="material-symbols-outlined text-gray-400">calendar_today</span>
                                    <div>
                                        <p class="text-sm text-gray-400">Bergabung</p>
                                        <p class="text-white font-medium"><?php echo date('d M Y', strtotime($admin['dibuat_pada'])); ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-white/5">
                                    <span class="material-symbols-outlined text-gray-400">history</span>
                                    <div>
                                        <p class="text-sm text-gray-400">Terakhir Login</p>
                                        <p class="text-white font-medium">
                                            <?php echo $admin['terakhir_login'] ? date('d M Y H:i', strtotime($admin['terakhir_login'])) : 'Belum pernah'; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Update Profile -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">person</span>
                                <h2 class="text-xl font-bold text-white">Informasi Profil</h2>
                            </div>
                            
                            <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                                <input type="hidden" name="update_profile" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap *</label>
                                        <input type="text" name="nama_lengkap" required 
                                               value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>"
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                                        <input type="email" name="email" required 
                                               value="<?php echo htmlspecialchars($admin['email']); ?>"
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                                        <input type="text" value="<?php echo htmlspecialchars($admin['username']); ?>"
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" disabled>
                                        <p class="text-xs text-gray-500 mt-2">Username tidak dapat diubah</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Role</label>
                                        <input type="text" value="<?php echo ucfirst($admin['role']); ?>"
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" disabled>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Foto Profil</label>
                                    <input type="file" name="foto" accept="image/*" 
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2">Ukuran maksimal 5MB, format: JPG, PNG, GIF</p>
                                </div>
                                
                                <div class="pt-4">
                                    <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Change Password -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">lock</span>
                                <h2 class="text-xl font-bold text-white">Ubah Password</h2>
                            </div>
                            
                            <form method="POST" action="" class="space-y-6">
                                <input type="hidden" name="change_password" value="1">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Password Saat Ini *</label>
                                    <input type="password" name="current_password" required 
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Password Baru *</label>
                                        <input type="password" name="new_password" required 
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password Baru *</label>
                                        <input type="password" name="confirm_password" required 
                                               class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                </div>
                                
                                <div class="p-4 bg-blue-500/10 border border-blue-500/20 rounded-lg">
                                    <p class="text-sm text-blue-400">
                                        <span class="font-semibold">Tips:</span> Gunakan password yang kuat dengan kombinasi huruf, angka, dan simbol.
                                        Minimal 6 karakter.
                                    </p>
                                </div>
                                
                                <div class="pt-4">
                                    <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-colors">
                                        Ubah Password
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Account Security -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">security</span>
                                <h2 class="text-xl font-bold text-white">Keamanan Akun</h2>
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 rounded-lg border border-white/10">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-green-400">check_circle</span>
                                        <div>
                                            <p class="font-medium text-white">Email Terverifikasi</p>
                                            <p class="text-sm text-gray-400">Email Anda telah terverifikasi</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-medium px-2 py-1 rounded bg-green-500/10 text-green-400">Aktif</span>
                                </div>
                                
                                <div class="flex items-center justify-between p-4 rounded-lg border border-white/10">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-green-400">check_circle</span>
                                        <div>
                                            <p class="font-medium text-white">Sesi Aktif</p>
                                            <p class="text-sm text-gray-400">1 sesi aktif</p>
                                        </div>
                                    </div>
                                    <a href="#" class="text-sm text-primary hover:text-primary/80">Lihat semua sesi</a>
                                </div>
                                
                                <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-lg">
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-400 text-xl mt-0.5">warning</span>
                                        <div>
                                            <h4 class="font-semibold text-white mb-1">Hapus Akun</h4>
                                            <p class="text-sm text-gray-400 mb-3">
                                                Menghapus akun akan menghapus semua data Anda secara permanen. Tindakan ini tidak dapat dibatalkan.
                                            </p>
                                            <button onclick="if(!confirm('Yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan!')) return false;"
                                                    class="px-4 py-2 bg-red-500/20 border border-red-500/30 text-red-400 hover:bg-red-500/30 rounded-lg text-sm font-medium transition-colors">
                                                Hapus Akun Saya
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>