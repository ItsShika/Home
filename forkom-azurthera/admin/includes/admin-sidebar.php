<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="w-64 bg-dark-surface border-r border-white/10 hidden md:block">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="size-10 rounded-lg bg-primary flex items-center justify-center text-white">
                <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-white"><?php echo $_SESSION['admin_nama']; ?></p>
                <p class="text-xs text-gray-400"><?php echo ucfirst($_SESSION['admin_role']); ?></p>
            </div>
        </div>
    </div>
    
    <nav class="p-4 space-y-1">
        <a href="dashboard.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'dashboard.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        
        <a href="manage-pemandu.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'manage-pemandu.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">groups</span>
            <span>Kelola Pemandu</span>
        </a>
        
        <a href="manage-galeri.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'manage-galeri.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">photo_library</span>
            <span>Kelola Galeri</span>
        </a>
        
        <?php if($_SESSION['admin_role'] == 'superadmin'): ?>
        <a href="manage-admin.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'manage-admin.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">manage_accounts</span>
            <span>Kelola Admin</span>
        </a>
        <?php endif; ?>
        
        <a href="settings.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'settings.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">settings</span>
            <span>Pengaturan</span>
        </a>
        
        <a href="logs.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'logs.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">history</span>
            <span>Log Aktivitas</span>
        </a>
        
        <a href="profile.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'profile.php' ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
            <span class="material-symbols-outlined">person</span>
            <span>Profil Saya</span>
        </a>
        
        <div class="pt-4 mt-4 border-t border-white/10">
            <a href="../index.php" target="_blank"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-white/5 hover:text-white transition-colors">
                <span class="material-symbols-outlined">visibility</span>
                <span>Lihat Website</span>
            </a>
            
            <a href="../logout.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                <span class="material-symbols-outlined">logout</span>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</div>