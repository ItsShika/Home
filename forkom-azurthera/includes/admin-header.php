<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$settings = getSettings($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Admin Panel - <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></title>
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
        body { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
    </style>
</head>
<body class="bg-dark-bg text-text-muted font-display min-h-screen">
<header class="sticky top-0 z-50 w-full bg-black/80 backdrop-blur-md border-b border-white/10 transition-colors duration-300">
    <div class="max-w-full mx-auto px-4 md:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <!-- Mobile menu button -->
            <button id="mobile-menu-toggle" class="md:hidden p-2 text-white hover:bg-white/5 rounded">
                <span class="material-symbols-outlined">menu</span>
            </button>
            
            <!-- Logo -->
            <a href="dashboard.php" class="flex items-center gap-3 text-white hover:opacity-80 transition-opacity">
                <div class="size-9 rounded bg-primary flex items-center justify-center text-white shadow-[0_0_15px_rgba(14,165,233,0.3)]">
                    <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-white">Admin Panel</h2>
                    <p class="text-xs text-gray-400"><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></p>
                </div>
            </a>
        </div>
        
        <!-- Right side -->
        <div class="flex items-center gap-4">
            <!-- Notifications -->
            <div class="relative">
                <button id="notifications-toggle" class="p-2 text-gray-400 hover:text-white hover:bg-white/5 rounded transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                    <?php
                    // Count unread messages
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM kontak WHERE dibaca = 'tidak'");
                    $unread_count = $stmt->fetch()['count'];
                    if ($unread_count > 0):
                    ?>
                    <span class="absolute -top-1 -right-1 size-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                        <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                    </span>
                    <?php endif; ?>
                </button>
                
                <!-- Notifications dropdown -->
                <div id="notifications-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-dark-surface border border-white/10 rounded-lg shadow-xl z-50">
                    <div class="p-4 border-b border-white/10">
                        <h3 class="font-semibold text-white">Notifikasi</h3>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        <?php
                        // Get recent unread messages
                        $stmt = $pdo->query("SELECT * FROM kontak WHERE dibaca = 'tidak' ORDER BY dibuat_pada DESC LIMIT 5");
                        $notifications = $stmt->fetchAll();
                        
                        if (count($notifications) > 0):
                            foreach ($notifications as $notif):
                        ?>
                        <a href="../kontak.php?view=<?php echo $notif['id']; ?>" class="block p-4 border-b border-white/5 hover:bg-white/5 transition-colors">
                            <div class="flex items-start gap-3">
                                <div class="size-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary">mail</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-white mb-1">Pesan baru dari <?php echo $notif['nama']; ?></p>
                                    <p class="text-xs text-gray-400 truncate"><?php echo $notif['subjek']; ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo date('d M H:i', strtotime($notif['dibuat_pada'])); ?></p>
                                </div>
                            </div>
                        </a>
                        <?php
                            endforeach;
                        else:
                        ?>
                        <div class="p-8 text-center">
                            <span class="material-symbols-outlined text-4xl text-gray-600 mb-2">notifications_off</span>
                            <p class="text-gray-400">Tidak ada notifikasi</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4 border-t border-white/10">
                        <a href="../kontak.php" class="block text-center text-sm text-primary hover:text-primary/80">
                            Lihat semua pesan
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- User menu -->
            <div class="relative">
                <button id="user-menu-toggle" class="flex items-center gap-2 p-1 hover:bg-white/5 rounded-full transition-colors border border-transparent hover:border-white/10">
                    <div class="size-8 rounded-full overflow-hidden bg-center bg-no-repeat bg-cover"
                         style='background-image: url("<?php echo $admin['foto'] ? UPLOAD_URL . $admin['foto'] : 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="%230ea5e9"><circle cx="50" cy="50" r="50"/><text x="50" y="60" text-anchor="middle" fill="white" font-size="40">' . substr($_SESSION['admin_nama'], 0, 1) . '</text></svg>'); ?>");'>
                    </div>
                    <span class="hidden md:block text-sm font-medium text-white"><?php echo $_SESSION['admin_nama']; ?></span>
                    <span class="material-symbols-outlined text-gray-400 text-sm">expand_more</span>
                </button>
                
                <!-- User dropdown -->
                <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-dark-surface border border-white/10 rounded-lg shadow-xl z-50">
                    <div class="p-4 border-b border-white/10">
                        <p class="font-medium text-white"><?php echo $_SESSION['admin_nama']; ?></p>
                        <p class="text-xs text-gray-400"><?php echo ucfirst($_SESSION['admin_role']); ?></p>
                    </div>
                    <div class="p-2">
                        <a href="profile.php" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded transition-colors">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                            <span>Profil Saya</span>
                        </a>
                        <a href="../index.php" target="_blank" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded transition-colors">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                            <span>Lihat Website</span>
                        </a>
                        <div class="border-t border-white/10 my-2"></div>
                        <a href="../logout.php" class="flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded transition-colors">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile sidebar -->
<div id="mobile-sidebar" class="fixed inset-0 z-40 hidden">
    <div class="absolute inset-0 bg-black/50" id="mobile-sidebar-overlay"></div>
    <div class="absolute inset-y-0 left-0 w-64 bg-dark-surface border-r border-white/10 transform -translate-x-full transition-transform duration-300" id="mobile-sidebar-content">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="size-8 rounded bg-primary flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                    </div>
                    <span class="text-lg font-bold text-white">Admin Panel</span>
                </div>
                <button id="mobile-sidebar-close" class="p-1 text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="flex items-center gap-3">
                <div class="size-10 rounded-full overflow-hidden"
                     style='background-image: url("<?php echo $admin['foto'] ? UPLOAD_URL . $admin['foto'] : 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="%230ea5e9"><circle cx="50" cy="50" r="50"/><text x="50" y="60" text-anchor="middle" fill="white" font-size="40">' . substr($_SESSION['admin_nama'], 0, 1) . '</text></svg>'); ?>"); background-size: cover;'>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white"><?php echo $_SESSION['admin_nama']; ?></p>
                    <p class="text-xs text-gray-400"><?php echo ucfirst($_SESSION['admin_role']); ?></p>
                </div>
            </div>
        </div>
        
        <nav class="p-4 space-y-1">
            <?php include 'admin/includes/admin-sidebar.php'; ?>
        </nav>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileSidebarOverlay = document.getElementById('mobile-sidebar-overlay');
    const mobileSidebarClose = document.getElementById('mobile-sidebar-close');
    const mobileSidebarContent = document.getElementById('mobile-sidebar-content');
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            mobileSidebar.classList.remove('hidden');
            setTimeout(() => {
                mobileSidebarContent.classList.remove('-translate-x-full');
            }, 10);
        });
    }
    
    if (mobileSidebarOverlay) {
        mobileSidebarOverlay.addEventListener('click', closeMobileSidebar);
    }
    
    if (mobileSidebarClose) {
        mobileSidebarClose.addEventListener('click', closeMobileSidebar);
    }
    
    function closeMobileSidebar() {
        mobileSidebarContent.classList.add('-translate-x-full');
        setTimeout(() => {
            mobileSidebar.classList.add('hidden');
        }, 300);
    }
    
    // Notifications toggle
    const notificationsToggle = document.getElementById('notifications-toggle');
    const notificationsDropdown = document.getElementById('notifications-dropdown');
    
    if (notificationsToggle) {
        notificationsToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            notificationsDropdown.classList.toggle('hidden');
        });
    }
    
    // User menu toggle
    const userMenuToggle = document.getElementById('user-menu-toggle');
    const userMenuDropdown = document.getElementById('user-menu-dropdown');
    
    if (userMenuToggle) {
        userMenuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            userMenuDropdown.classList.toggle('hidden');
        });
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (notificationsDropdown && !notificationsDropdown.contains(e.target) && !notificationsToggle.contains(e.target)) {
            notificationsDropdown.classList.add('hidden');
        }
        
        if (userMenuDropdown && !userMenuDropdown.contains(e.target) && !userMenuToggle.contains(e.target)) {
            userMenuDropdown.classList.add('hidden');
        }
    });
});
</script>