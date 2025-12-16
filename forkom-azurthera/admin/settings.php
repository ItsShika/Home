<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        updateSetting($pdo, $key, $value);
    }
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $upload_result = uploadFile($_FILES['logo'], ['jpg', 'jpeg', 'png', 'gif']);
        if (isset($upload_result['filename'])) {
            updateSetting($pdo, 'logo', $upload_result['filename']);
        }
    }
    
    // Handle favicon upload
    if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] == 0) {
        $upload_result = uploadFile($_FILES['favicon'], ['ico', 'png']);
        if (isset($upload_result['filename'])) {
            updateSetting($pdo, 'favicon', $upload_result['filename']);
        }
    }
    
    addLog($pdo, $_SESSION['admin_id'], 'update', 'Mengupdate pengaturan sistem');
    $_SESSION['success'] = 'Pengaturan berhasil diperbarui!';
    header('Location: settings.php');
    exit();
}

// Get all settings
$settings_list = getAllSettings($pdo);
$settings = [];
foreach ($settings_list as $s) {
    $settings[$s['nama_setting']] = $s;
}
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pengaturan - Admin Forkom Pemandu</title>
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
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Pengaturan Sistem</h1>
                    <p class="text-gray-400">Kelola pengaturan website dan konfigurasi</p>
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

                <!-- Settings Form -->
                <form method="POST" action="settings.php" enctype="multipart/form-data">
                    <div class="space-y-8">
                        <!-- General Settings -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">settings</span>
                                <h2 class="text-xl font-bold text-white">Pengaturan Umum</h2>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Organisasi</label>
                                    <input type="text" name="settings[nama_organisasi]" 
                                           value="<?php echo $settings['nama_organisasi']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['nama_organisasi']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Tagline</label>
                                    <input type="text" name="settings[tagline]" 
                                           value="<?php echo $settings['tagline']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['tagline']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Singkat</label>
                                    <textarea name="settings[deskripsi_singkat]" rows="3"
                                              class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $settings['deskripsi_singkat']['nilai_setting'] ?? ''; ?></textarea>
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['deskripsi_singkat']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Warna Tema</label>
                                    <div class="flex items-center gap-4">
                                        <input type="color" name="settings[theme_color]" 
                                               value="<?php echo $settings['theme_color']['nilai_setting'] ?? '#0ea5e9'; ?>"
                                               class="w-16 h-10 cursor-pointer">
                                        <input type="text" name="settings[theme_color]" 
                                               value="<?php echo $settings['theme_color']['nilai_setting'] ?? '#0ea5e9'; ?>"
                                               class="flex-1 px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['theme_color']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Logo</label>
                                    <input type="file" name="logo" accept="image/*"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <?php if(isset($settings['logo']['nilai_setting']) && $settings['logo']['nilai_setting']): ?>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-400 mb-2">Logo saat ini:</p>
                                        <img src="<?php echo UPLOAD_URL . $settings['logo']['nilai_setting']; ?>" alt="Logo" class="w-32 h-16 object-contain">
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Favicon</label>
                                    <input type="file" name="favicon" accept=".ico,image/png"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <?php if(isset($settings['favicon']['nilai_setting']) && $settings['favicon']['nilai_setting']): ?>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-400 mb-2">Favicon saat ini:</p>
                                        <img src="<?php echo UPLOAD_URL . $settings['favicon']['nilai_setting']; ?>" alt="Favicon" class="w-8 h-8">
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Settings -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">contact_page</span>
                                <h2 class="text-xl font-bold text-white">Kontak</h2>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Alamat</label>
                                    <textarea name="settings[alamat]" rows="2"
                                              class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo $settings['alamat']['nilai_setting'] ?? ''; ?></textarea>
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['alamat']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Telepon</label>
                                    <input type="text" name="settings[telepon]" 
                                           value="<?php echo $settings['telepon']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['telepon']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                                    <input type="email" name="settings[email]" 
                                           value="<?php echo $settings['email']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['email']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Teks Footer</label>
                                    <input type="text" name="settings[footer_text]" 
                                           value="<?php echo $settings['footer_text']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['footer_text']['deskripsi'] ?? ''; ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Settings -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">share</span>
                                <h2 class="text-xl font-bold text-white">Media Sosial</h2>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Facebook URL</label>
                                    <input type="url" name="settings[facebook]" 
                                           value="<?php echo $settings['facebook']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['facebook']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Instagram URL</label>
                                    <input type="url" name="settings[instagram]" 
                                           value="<?php echo $settings['instagram']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['instagram']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">LinkedIn URL</label>
                                    <input type="url" name="settings[linkedin]" 
                                           value="<?php echo $settings['linkedin']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['linkedin']['deskripsi'] ?? ''; ?></p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Twitter/X URL</label>
                                    <input type="url" name="settings[twitter]" 
                                           value="<?php echo $settings['twitter']['nilai_setting'] ?? ''; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2"><?php echo $settings['twitter']['deskripsi'] ?? ''; ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- System Settings -->
                        <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/10">
                                <span class="material-symbols-outlined text-primary">terminal</span>
                                <h2 class="text-xl font-bold text-white">Sistem</h2>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Maintenance Mode</label>
                                    <select name="settings[maintenance]" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="0" <?php echo ($settings['maintenance']['nilai_setting'] ?? 0) == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
                                        <option value="1" <?php echo ($settings['maintenance']['nilai_setting'] ?? 0) == 1 ? 'selected' : ''; ?>>Aktif</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-2">Aktifkan mode maintenance untuk menghentikan akses publik</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Auto Backup</label>
                                    <select name="settings[auto_backup]" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="0" <?php echo ($settings['auto_backup']['nilai_setting'] ?? 0) == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
                                        <option value="1" <?php echo ($settings['auto_backup']['nilai_setting'] ?? 0) == 1 ? 'selected' : ''; ?>>Aktif</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-2">Otomatis backup database setiap hari</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Max Upload Size (MB)</label>
                                    <input type="number" name="settings[max_upload]" min="1" max="50" 
                                           value="<?php echo $settings['max_upload']['nilai_setting'] ?? 5; ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-2">Ukuran maksimal file upload (1-50 MB)</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Email Notification</label>
                                    <select name="settings[email_notif]" class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="0" <?php echo ($settings['email_notif']['nilai_setting'] ?? 0) == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
                                        <option value="1" <?php echo ($settings['email_notif']['nilai_setting'] ?? 0) == 1 ? 'selected' : ''; ?>>Aktif</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-2">Kirim notifikasi email untuk pesan kontak baru</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                                Simpan Pengaturan
                            </button>
                            <button type="reset" class="px-6 py-3 border border-white/20 hover:bg-white/5 text-white font-semibold rounded-lg transition-colors">
                                Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>