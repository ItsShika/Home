<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$settings = getSettings($pdo);
$divisi = getDivisi($pdo);
$pemandu_highlight = getPemandu($pdo, null, 4);
$galeri = getGaleri($pdo, 6);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "<?php echo $settings['theme_color'] ?? '#0ea5e9'; ?>",
                        "primary-light": "#0f172a",
                        "primary-dark": "#0284c7",
                        "background-light": "#f0f9ff",
                        "background-dark": "#020617",
                        "surface-dark": "#0f172a",
                        "surface-darker": "#1e293b",
                        "text-main": "#94a3b8",
                        "text-heading": "#f8fafc",
                        "text-secondary": "#64748b",
                        "accent-glow": "rgba(14, 165, 233, 0.15)",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"],
                        "body": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.75rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "2xl": "2rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(0, 0, 0, 0.5)',
                        'glow': '0 0 20px rgba(14, 165, 233, 0.3)',
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.1)',
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: "Plus Jakarta Sans", "sans-serif";
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .glass-nav {
            background: rgba(2, 6, 23, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .hero-overlay {
            background: linear-gradient(to right, #020617 30%, rgba(2, 6, 23, 0.7) 60%, transparent 100%);
        }
    </style>
</head>
<body class="bg-background-dark text-gray-300 antialiased selection:bg-primary/30 selection:text-white">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    
    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    
    <main class="flex flex-1 flex-col items-center">
        <!-- Hero Section -->
        <section class="w-full relative min-h-[600px] flex items-center">
            <div class="absolute inset-0 w-full h-full bg-cover bg-center z-0" style='background-image: url("https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2084&q=80");'>
            </div>
            <div class="absolute inset-0 z-10 bg-gradient-to-r from-background-dark via-background-dark/90 to-transparent"></div>
            <div class="absolute inset-0 z-10 bg-gradient-to-t from-background-dark via-transparent to-transparent"></div>
            <div class="relative z-20 w-full max-w-[1400px] mx-auto px-6 md:px-12 py-20 flex flex-col justify-center h-full">
                <div class="max-w-2xl flex flex-col gap-6">
                    <div class="flex items-center gap-3">
                        <div class="h-px w-8 bg-primary"></div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Selamat Datang</span>
                    </div>
                    <h1 class="font-display text-5xl font-bold leading-tight tracking-tight text-white md:text-7xl">
                        <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?><br/>
                        <span class="text-primary"><?php echo $settings['tagline'] ?? 'Menghubungkan, Menginspirasi, Berkembang'; ?></span>
                    </h1>
                    <p class="text-lg leading-relaxed text-gray-400 max-w-xl border-l-2 border-white/10 pl-6">
                        <?php echo $settings['deskripsi_singkat'] ?? 'Forum komunikasi pemandu sebagai wadah silaturahmi dan pengembangan profesional'; ?>
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <a href="pemandu.php" class="flex h-14 min-w-[180px] cursor-pointer items-center justify-center rounded-full bg-primary px-8 text-sm font-bold uppercase tracking-wide text-white shadow-glow transition-transform hover:-translate-y-1 hover:bg-primary-dark active:scale-95">
                            Lihat Pemandu
                        </a>
                        <a href="tentang.php" class="flex h-14 min-w-[160px] cursor-pointer items-center justify-center gap-2 rounded-full border border-white/20 bg-transparent px-8 text-sm font-bold uppercase tracking-wide text-white backdrop-blur-sm transition-transform hover:bg-white/5 hover:border-white/40 active:scale-95">
                            <span class="material-symbols-outlined text-[20px]">info</span>
                            Tentang Kami
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="w-full bg-background-dark border-b border-white/5">
            <div class="max-w-[1400px] mx-auto px-6 py-12 md:px-12">
                <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                    <?php 
                    $stats = [
                        ['value' => count($pemandu_highlight) * 50, 'label' => 'Pemandu Terdaftar'],
                        ['value' => count($divisi), 'label' => 'Total Divisi'],
                        ['value' => 3, 'label' => 'Acara Mendatang'],
                        ['value' => count($galeri), 'label' => 'Foto Galeri']
                    ];
                    
                    foreach($stats as $stat): 
                    ?>
                    <div class="flex flex-col gap-1 border-l border-white/10 pl-6">
                        <span class="text-4xl font-bold text-white"><?php echo $stat['value']; ?>+</span>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-500"><?php echo $stat['label']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Featured Pemandu -->
        <section class="w-full bg-background-dark py-20">
            <div class="max-w-[1400px] mx-auto px-6 md:px-12">
                <div class="mb-12 flex items-end justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-2">Sorotan Pemandu</h2>
                        <div class="h-1 w-20 bg-primary rounded-full"></div>
                    </div>
                    <a href="pemandu.php" class="hidden items-center gap-2 text-sm font-bold uppercase tracking-wider text-white hover:text-primary transition-colors md:flex">
                        Lihat Semua <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach($pemandu_highlight as $pemandu): ?>
                    <div class="group relative overflow-hidden rounded-xl bg-surface-dark border border-white/5 transition-all duration-300 hover:border-primary/50 hover:shadow-glow">
                        <div class="aspect-[3/4] w-full overflow-hidden">
                            <?php if($pemandu['foto']): ?>
                            <img src="<?php echo UPLOAD_URL . $pemandu['foto']; ?>" alt="<?php echo $pemandu['nama_lengkap']; ?>" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80 group-hover:opacity-100">
                            <?php else: ?>
                            <div class="h-full w-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center">
                                <span class="text-4xl font-bold text-white/60"><?php echo substr($pemandu['nama_lengkap'], 0, 1); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-6">
                            <span class="mb-2 inline-block rounded bg-primary px-2 py-0.5 text-[10px] font-bold uppercase text-white">
                                <?php echo $pemandu['nama_divisi'] ?? 'Umum'; ?>
                            </span>
                            <h3 class="text-xl font-bold text-white"><?php echo $pemandu['nama_lengkap']; ?></h3>
                            <p class="text-sm font-medium text-gray-400"><?php echo $pemandu['jabatan'] ?? 'Pemandu'; ?></p>
                        </div>
                        <a href="pemandu-detail.php?id=<?php echo $pemandu['id']; ?>" class="absolute inset-0 z-10"></a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="w-full bg-background-dark py-20 border-t border-white/5">
            <div class="max-w-[1400px] mx-auto px-6 md:px-12 text-center mb-12">
                <h2 class="text-3xl font-bold text-white uppercase tracking-tight">Galeri Kegiatan</h2>
                <div class="h-1 w-24 bg-primary mx-auto mt-4 rounded-full"></div>
            </div>
            <div class="max-w-[1400px] mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach($galeri as $item): ?>
                <div class="group cursor-pointer">
                    <div class="relative aspect-video w-full overflow-hidden rounded-lg bg-gray-900">
                        <img src="<?php echo UPLOAD_URL . $item['foto']; ?>" alt="<?php echo $item['judul']; ?>" class="h-full w-full object-cover opacity-60 transition-opacity group-hover:opacity-80">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white shadow-glow transition-transform group-hover:scale-110">
                                <span class="material-symbols-outlined">photo</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-lg font-bold text-white group-hover:text-primary"><?php echo $item['judul']; ?></h4>
                        <p class="text-xs text-gray-500 uppercase mt-1">
                            <?php echo date('d M Y', strtotime($item['dibuat_pada'])); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</div>
</body>
</html>