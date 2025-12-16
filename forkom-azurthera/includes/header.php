<?php
$settings = getSettings($pdo);
?>
<header class="sticky top-0 z-50 flex w-full items-center justify-between glass-nav px-6 py-5 md:px-12 transition-all duration-300">
    <div class="mx-auto flex w-full max-w-[1400px] items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="index.php" class="flex items-center gap-3">
                <div class="flex size-10 items-center justify-center rounded-lg bg-primary text-white shadow-glow">
                    <span class="material-symbols-outlined text-[24px]">groups</span>
                </div>
                <h2 class="text-xl font-bold tracking-tight text-white uppercase"><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></h2>
            </a>
        </div>
        <div class="hidden flex-1 justify-end gap-12 md:flex items-center">
            <nav class="flex items-center gap-8">
                <a class="text-xs font-bold uppercase tracking-widest text-white hover:text-primary transition-colors" href="index.php">Beranda</a>
                <a class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors" href="pemandu.php">Pemandu</a>
                <a class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors" href="divisi.php">Divisi</a>
                <a class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors" href="galeri.php">Galeri</a>
                <a class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition-colors" href="kontak.php">Kontak</a>
            </nav>
            <div class="h-6 w-px bg-white/10"></div>
            <div class="flex items-center gap-6">
                <a class="text-sm font-semibold text-white hover:text-primary" href="login.php">Login</a>
                <a href="pemandu.php" class="group flex h-10 cursor-pointer items-center justify-center gap-2 rounded-full border border-white/20 bg-transparent px-6 text-sm font-bold text-white transition-all hover:border-primary hover:bg-primary hover:shadow-glow active:scale-95">
                    <span>Cari Pemandu</span>
                </a>
            </div>
        </div>
        <button class="flex md:hidden text-white" id="mobile-menu-button">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
</header>

<!-- Mobile Menu -->
<div class="hidden md:hidden fixed inset-0 z-40 bg-black/95 backdrop-blur-sm" id="mobile-menu">
    <div class="flex h-full flex-col p-6">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <div class="flex size-8 items-center justify-center rounded-lg bg-primary text-white">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                </div>
                <span class="text-lg font-bold text-white"><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></span>
            </div>
            <button class="text-white" id="close-mobile-menu">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="flex flex-col gap-6">
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="index.php">Beranda</a>
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="pemandu.php">Pemandu</a>
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="divisi.php">Divisi</a>
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="galeri.php">Galeri</a>
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="kontak.php">Kontak</a>
            <a class="text-lg font-medium text-white border-b border-white/10 pb-4" href="login.php">Login</a>
        </nav>
    </div>
</div>

<script>
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.remove('hidden');
});

document.getElementById('close-mobile-menu').addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.add('hidden');
});
</script>