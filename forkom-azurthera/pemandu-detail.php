<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$pemandu = getPemanduDetail($pdo, $id);

if (!$pemandu) {
    header('Location: 404.php');
    exit();
}

// Get related pemandu (same divisi)
$related = getPemandu($pdo, $pemandu['divisi_id'], 4);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $pemandu['nama_lengkap']; ?> - Profil Pemandu</title>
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
                        "primary-dark": "#0284c7",
                        "accent-red": "#ef4444",
                        "dark-bg": "#000000",
                        "dark-surface": "#121212",
                        "dark-surface-hover": "#1e1e1e",
                        "dark-border": "#27272a",
                        "text-main": "#ffffff",
                        "text-muted": "#a1a1aa",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        "full": "9999px"
                    },
                    backgroundImage: {
                        'gradient-dark': 'linear-gradient(to bottom, #18181b, #000000)',
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        .icon-filled {
            font-variation-settings: 'FILL' 1;
        }
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-dark-bg text-text-muted font-display min-h-screen flex flex-col transition-colors duration-300 selection:bg-primary selection:text-white">
    
    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    
    <main class="flex-1 w-full max-w-[1200px] mx-auto px-4 md:px-8 py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium mb-8 text-zinc-500 uppercase tracking-widest">
            <a class="hover:text-primary transition-colors" href="index.php">Beranda</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="pemandu.php">Pemandu</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-white"><?php echo $pemandu['nama_lengkap']; ?></span>
        </nav>
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Sidebar Profile -->
            <div class="lg:col-span-4 sticky top-28">
                <div class="bg-dark-surface border border-white/5 rounded-xl overflow-hidden shadow-2xl shadow-black/50">
                    <div class="h-48 w-full bg-gradient-to-r from-primary/20 to-primary/40 relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-dark-surface/80 to-transparent"></div>
                        <div class="absolute inset-0 bg-primary/10 mix-blend-overlay"></div>
                    </div>
                    <div class="px-8 pb-8 relative">
                        <div class="relative -mt-24 mb-6 flex justify-center">
                            <div class="size-36 rounded-full p-1 bg-dark-surface shadow-[0_0_20px_rgba(0,0,0,0.8)]">
                                <?php if($pemandu['foto']): ?>
                                <img src="<?php echo UPLOAD_URL . $pemandu['foto']; ?>" alt="<?php echo $pemandu['nama_lengkap']; ?>" 
                                     class="w-full h-full rounded-full object-cover border border-white/10">
                                <?php else: ?>
                                <div class="w-full h-full rounded-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center border border-white/10">
                                    <span class="text-4xl font-bold text-white"><?php echo substr($pemandu['nama_lengkap'], 0, 1); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-center mb-8">
                            <h1 class="text-3xl font-bold text-white mb-2 tracking-tight"><?php echo $pemandu['nama_lengkap']; ?></h1>
                            <div class="flex flex-col items-center gap-2 mt-4">
                                <?php if($pemandu['nama_divisi']): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded border border-primary/30 bg-primary/10 text-primary text-xs font-bold tracking-wider uppercase">
                                    <?php echo $pemandu['nama_divisi']; ?>
                                    <?php if($pemandu['tahun_angkatan']): ?>
                                     • <?php echo $pemandu['tahun_angkatan']; ?>
                                    <?php endif; ?>
                                </span>
                                <?php endif; ?>
                                <?php if($pemandu['jabatan']): ?>
                                <p class="text-lg font-semibold text-white mt-2"><?php echo $pemandu['jabatan']; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Contact Info -->
                        <?php if($pemandu['email'] || $pemandu['telepon']): ?>
                        <div class="mb-8">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-4">Kontak</h4>
                            <div class="space-y-3">
                                <?php if($pemandu['email']): ?>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-zinc-500">mail</span>
                                    <span class="text-sm text-zinc-300"><?php echo $pemandu['email']; ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if($pemandu['telepon']): ?>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-zinc-500">phone</span>
                                    <span class="text-sm text-zinc-300"><?php echo $pemandu['telepon']; ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Social Media -->
                        <?php if($pemandu['linkedin'] || $pemandu['instagram']): ?>
                        <div class="mb-8">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-4">Media Sosial</h4>
                            <div class="flex gap-3">
                                <?php if($pemandu['linkedin']): ?>
                                <a href="<?php echo $pemandu['linkedin']; ?>" target="_blank" 
                                   class="size-10 flex items-center justify-center rounded border border-white/10 text-zinc-400 hover:text-[#0077b5] hover:border-[#0077b5] transition-all">
                                    <span class="material-symbols-outlined">link</span>
                                </a>
                                <?php endif; ?>
                                
                                <?php if($pemandu['instagram']): ?>
                                <a href="<?php echo $pemandu['instagram']; ?>" target="_blank"
                                   class="size-10 flex items-center justify-center rounded border border-white/10 text-zinc-400 hover:text-[#E4405F] hover:border-[#E4405F] transition-all">
                                    <span class="material-symbols-outlined">photo_camera</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- About Section -->
                <?php if($pemandu['deskripsi']): ?>
                <section class="bg-dark-surface border border-white/5 rounded-xl p-8 hover:border-white/10 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-3">
                            Tentang
                        </h3>
                        <div class="h-px bg-white/10 flex-1 ml-6"></div>
                    </div>
                    <div class="prose prose-invert prose-sm max-w-none text-zinc-400 leading-relaxed font-light">
                        <?php echo nl2br($pemandu['deskripsi']); ?>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Keahlian Section -->
                <?php if($pemandu['keahlian']): ?>
                <section class="bg-dark-surface border border-white/5 rounded-xl p-8 hover:border-white/10 transition-colors">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-3">
                            Keahlian
                        </h3>
                        <div class="h-px bg-white/10 flex-1 ml-6"></div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php 
                        $keahlian = explode(',', $pemandu['keahlian']);
                        foreach($keahlian as $skill):
                            $skill = trim($skill);
                            if($skill):
                        ?>
                        <span class="px-3 py-1.5 rounded bg-white/5 text-zinc-300 text-xs font-medium border border-white/5 hover:border-primary/50 hover:text-primary transition-colors cursor-default">
                            <?php echo $skill; ?>
                        </span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Pengalaman Section -->
                <?php if($pemandu['pengalaman']): ?>
                <section class="bg-dark-surface border border-white/5 rounded-xl p-8 hover:border-white/10 transition-colors">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-3">
                            Pengalaman
                        </h3>
                        <div class="h-px bg-white/10 flex-1 ml-6"></div>
                    </div>
                    <div class="prose prose-invert prose-sm max-w-none text-zinc-400 leading-relaxed font-light">
                        <?php echo nl2br($pemandu['pengalaman']); ?>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Prestasi Section -->
                <?php if($pemandu['prestasi']): ?>
                <section class="bg-dark-surface border border-white/5 rounded-xl p-8 hover:border-white/10 transition-colors">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-3">
                            Prestasi
                        </h3>
                        <div class="h-px bg-white/10 flex-1 ml-6"></div>
                    </div>
                    <div class="prose prose-invert prose-sm max-w-none text-zinc-400 leading-relaxed font-light">
                        <?php echo nl2br($pemandu['prestasi']); ?>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Related Pemandu -->
                <?php if(count($related) > 1): ?>
                <section class="bg-dark-surface border border-white/5 rounded-xl p-8 hover:border-white/10 transition-colors">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-3">
                            Pemandu Lainnya
                        </h3>
                        <div class="h-px bg-white/10 flex-1 ml-6"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php 
                        $count = 0;
                        foreach($related as $rel):
                            if($rel['id'] != $pemandu['id'] && $count < 2):
                                $count++;
                        ?>
                        <a href="pemandu-detail.php?id=<?php echo $rel['id']; ?>" 
                           class="group flex items-center gap-4 p-4 rounded-lg border border-white/5 hover:border-primary/50 hover:bg-white/5 transition-all">
                            <div class="size-12 rounded-full overflow-hidden flex-shrink-0">
                                <?php if($rel['foto']): ?>
                                <img src="<?php echo UPLOAD_URL . $rel['foto']; ?>" alt="<?php echo $rel['nama_lengkap']; ?>" 
                                     class="w-full h-full object-cover">
                                <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-primary/30 to-primary/50 flex items-center justify-center">
                                    <span class="text-lg font-bold text-white"><?php echo substr($rel['nama_lengkap'], 0, 1); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white group-hover:text-primary transition-colors">
                                    <?php echo $rel['nama_lengkap']; ?>
                                </h4>
                                <p class="text-sm text-zinc-400"><?php echo $rel['jabatan'] ?? 'Pemandu'; ?></p>
                            </div>
                        </a>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </section>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>