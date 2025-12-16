<?php
$settings = getSettings($pdo);
?>
<footer class="mt-auto w-full border-t border-white/5 bg-[#020617] px-6 py-16 text-gray-400">
    <div class="mx-auto flex max-w-[1400px] flex-col gap-12 md:px-12">
        <div class="flex flex-col justify-between gap-12 md:flex-row">
            <div class="flex max-w-sm flex-col gap-6">
                <div class="flex items-center gap-3 text-white">
                    <div class="flex size-8 items-center justify-center rounded bg-primary text-white shadow-glow">
                        <span class="material-symbols-outlined text-[18px]">groups</span>
                    </div>
                    <h3 class="text-lg font-bold tracking-tight uppercase"><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></h3>
                </div>
                <p class="text-sm leading-relaxed text-gray-500">
                    <?php echo $settings['deskripsi_singkat'] ?? 'Forum komunikasi pemandu sebagai wadah silaturahmi dan pengembangan profesional'; ?>
                </p>
                <div class="flex gap-4">
                    <?php if($settings['facebook']): ?>
                    <a class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-600 hover:text-white transition-all" href="<?php echo $settings['facebook']; ?>" target="_blank">
                        <span class="material-symbols-outlined text-[20px]">facebook</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if($settings['instagram']): ?>
                    <a class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-pink-600 hover:text-white transition-all" href="<?php echo $settings['instagram']; ?>" target="_blank">
                        <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if($settings['linkedin']): ?>
                    <a class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-700 hover:text-white transition-all" href="<?php echo $settings['linkedin']; ?>" target="_blank">
                        <span class="material-symbols-outlined text-[20px]">linkedin</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex flex-wrap gap-12 sm:gap-24">
                <div class="flex flex-col gap-5">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white">Navigasi</h4>
                    <div class="flex flex-col gap-3">
                        <a class="text-sm font-medium hover:text-primary transition-colors" href="index.php">Beranda</a>
                        <a class="text-sm font-medium hover:text-primary transition-colors" href="pemandu.php">Pemandu</a>
                        <a class="text-sm font-medium hover:text-primary transition-colors" href="galeri.php">Galeri</a>
                    </div>
                </div>
                <div class="flex flex-col gap-5">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white">Legal</h4>
                    <div class="flex flex-col gap-3">
                        <a class="text-sm font-medium hover:text-primary transition-colors" href="#">Kebijakan Privasi</a>
                        <a class="text-sm font-medium hover:text-primary transition-colors" href="#">Syarat & Ketentuan</a>
                    </div>
                </div>
                <div class="flex flex-col gap-5">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white">Kontak</h4>
                    <div class="flex flex-col gap-3">
                        <p class="text-sm"><?php echo $settings['alamat'] ?? ''; ?></p>
                        <p class="text-sm"><?php echo $settings['telepon'] ?? ''; ?></p>
                        <p class="text-sm"><?php echo $settings['email'] ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center justify-between gap-4 border-t border-white/5 pt-8 text-center md:flex-row">
            <p class="text-xs font-medium text-gray-600"><?php echo $settings['footer_text'] ?? '© 2024 Forkom Pemandu. Hak Cipta Dilindungi.'; ?></p>
            <div class="flex items-center gap-6">
                <a class="text-xs font-medium text-gray-600 hover:text-primary" href="#">Privacy</a>
                <a class="text-xs font-medium text-gray-600 hover:text-primary" href="#">Terms</a>
                <a class="text-xs font-medium text-gray-600 hover:text-primary" href="kontak.php">Kontak</a>
            </div>
        </div>
    </div>
</footer>