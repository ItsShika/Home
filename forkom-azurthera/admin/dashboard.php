<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

$admin_id = $_SESSION['admin_id'];

// Get stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pemandu WHERE status = 'aktif'");
$total_pemandu = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM divisi WHERE status = 'aktif'");
$total_divisi = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM galeri");
$total_galeri = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM kontak WHERE dibaca = 'tidak'");
$total_pesan_baru = $stmt->fetch()['total'];

// Recent activities
$stmt = $pdo->query("SELECT * FROM logs ORDER BY dibuat_pada DESC LIMIT 5");
$recent_logs = $stmt->fetchAll();

// Recent pemandu
$stmt = $pdo->query("SELECT p.*, d.nama_divisi FROM pemandu p LEFT JOIN divisi d ON p.divisi_id = d.id ORDER BY p.dibuat_pada DESC LIMIT 5");
$recent_pemandu = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Dashboard Admin - Forkom Pemandu</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-dark-bg text-text-muted font-display min-h-screen">
    <!-- Admin Header -->
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <!-- Sidebar -->
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-full">
                <!-- Welcome Banner -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Selamat Datang, <?php echo $_SESSION['admin_nama']; ?>!</h1>
                    <p class="text-gray-400">Dashboard administrasi sistem Forkom Pemandu</p>
                </div>
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-300 mb-1">Total Pemandu</p>
                                <h3 class="text-3xl font-bold text-white"><?php echo $total_pemandu; ?></h3>
                            </div>
                            <div class="size-12 rounded-lg bg-blue-500/30 flex items-center justify-center">
                                <span class="material-symbols-outlined text-blue-300">groups</span>
                            </div>
                        </div>
                        <a href="manage-pemandu.php" class="mt-4 inline-flex items-center text-sm text-blue-300 hover:text-white">
                            Lihat semua <span class="material-symbols-outlined text-sm ml-1">chevron_right</span>
                        </a>
                    </div>
                    
                    <div class="bg-gradient-to-br from-emerald-500/20 to-emerald-600/20 border border-emerald-500/30 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-emerald-300 mb-1">Total Divisi</p>
                                <h3 class="text-3xl font-bold text-white"><?php echo $total_divisi; ?></h3>
                            </div>
                            <div class="size-12 rounded-lg bg-emerald-500/30 flex items-center justify-center">
                                <span class="material-symbols-outlined text-emerald-300">category</span>
                            </div>
                        </div>
                        <a href="manage-galeri.php" class="mt-4 inline-flex items-center text-sm text-emerald-300 hover:text-white">
                            Lihat semua <span class="material-symbols-outlined text-sm ml-1">chevron_right</span>
                        </a>
                    </div>
                    
                    <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-300 mb-1">Total Galeri</p>
                                <h3 class="text-3xl font-bold text-white"><?php echo $total_galeri; ?></h3>
                            </div>
                            <div class="size-12 rounded-lg bg-purple-500/30 flex items-center justify-center">
                                <span class="material-symbols-outlined text-purple-300">photo_library</span>
                            </div>
                        </div>
                        <a href="manage-galeri.php" class="mt-4 inline-flex items-center text-sm text-purple-300 hover:text-white">
                            Lihat semua <span class="material-symbols-outlined text-sm ml-1">chevron_right</span>
                        </a>
                    </div>
                    
                    <div class="bg-gradient-to-br from-amber-500/20 to-amber-600/20 border border-amber-500/30 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-amber-300 mb-1">Pesan Baru</p>
                                <h3 class="text-3xl font-bold text-white"><?php echo $total_pesan_baru; ?></h3>
                            </div>
                            <div class="size-12 rounded-lg bg-amber-500/30 flex items-center justify-center">
                                <span class="material-symbols-outlined text-amber-300">mail</span>
                            </div>
                        </div>
                        <a href="kontak.php" class="mt-4 inline-flex items-center text-sm text-amber-300 hover:text-white">
                            Lihat pesan <span class="material-symbols-outlined text-sm ml-1">chevron_right</span>
                        </a>
                    </div>
                </div>
                
                <!-- Recent Content -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Recent Pemandu -->
                    <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-white">Pemandu Terbaru</h3>
                            <a href="manage-pemandu.php" class="text-sm text-primary hover:text-primary-soft">Lihat semua</a>
                        </div>
                        <div class="space-y-4">
                            <?php foreach($recent_pemandu as $pemandu): ?>
                            <div class="flex items-center gap-4 p-3 rounded-lg border border-white/5 hover:bg-white/5 transition-colors">
                                <div class="size-12 rounded-full overflow-hidden flex-shrink-0">
                                    <?php if($pemandu['foto']): ?>
                                    <img src="<?php echo UPLOAD_URL . $pemandu['foto']; ?>" alt="<?php echo $pemandu['nama_lengkap']; ?>" 
                                         class="w-full h-full object-cover">
                                    <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center">
                                        <span class="text-lg font-bold text-white"><?php echo substr($pemandu['nama_lengkap'], 0, 1); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-white truncate"><?php echo $pemandu['nama_lengkap']; ?></h4>
                                    <p class="text-sm text-gray-400 truncate"><?php echo $pemandu['jabatan'] ?? 'Pemandu'; ?></p>
                                </div>
                                <span class="text-xs text-gray-500"><?php echo date('d M', strtotime($pemandu['dibuat_pada'])); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Recent Activities -->
                    <div class="bg-dark-surface rounded-xl border border-white/10 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-white">Aktivitas Terbaru</h3>
                            <a href="logs.php" class="text-sm text-primary hover:text-primary-soft">Lihat log</a>
                        </div>
                        <div class="space-y-4">
                            <?php foreach($recent_logs as $log): ?>
                            <div class="p-3 rounded-lg border border-white/5 hover:bg-white/5 transition-colors">
                                <div class="flex items-start justify-between mb-1">
                                    <h4 class="font-semibold text-white"><?php echo $log['aksi']; ?></h4>
                                    <span class="text-xs text-gray-500"><?php echo date('H:i', strtotime($log['dibuat_pada'])); ?></span>
                                </div>
                                <p class="text-sm text-gray-400"><?php echo $log['keterangan']; ?></p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-xs text-gray-500">IP: <?php echo $log['ip_address']; ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Admin Footer -->
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>