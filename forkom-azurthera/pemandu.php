<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$search = $_GET['search'] ?? '';
$divisi_id = $_GET['divisi'] ?? null;
$page = $_GET['page'] ?? 1;
$per_page = 12;

// Get pemandu with pagination
$pemandu = getPemandu($pdo, $divisi_id, null, $search);
$total = count($pemandu);
$total_pages = ceil($total / $per_page);

// Paginate results
$offset = ($page - 1) * $per_page;
$pemandu_paginated = array_slice($pemandu, $offset, $per_page);

$divisi_list = getDivisi($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Daftar Pemandu - Forkom Pemandu</title>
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
                        "primary": "#3B9AE1",
                        "primary-hover": "#60A5FA",
                        "primary-dim": "rgba(59, 154, 225, 0.15)",
                        "background-dark": "#050505",
                        "surface-dark": "#0f0f0f",
                        "surface-lighter": "#1a1a1a",
                        "text-main": "#FFFFFF",
                        "text-muted": "#A1A1AA",
                        "text-dim": "#52525B",
                        "border-dark": "#27272A",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    boxShadow: {
                        'glow': '0 0 20px -5px rgba(59, 154, 225, 0.3)',
                        'card-hover': '0 20px 40px -10px rgba(0, 0, 0, 0.5)',
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: "Plus Jakarta Sans", "sans-serif";
            background-color: #050505;
            color: #ffffff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f0f0f;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3f3f46;
        }
    </style>
</head>
<body class="bg-background-dark min-h-screen flex flex-col font-display text-text-main antialiased selection:bg-primary/30 selection:text-white">
    
    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    
    <main class="flex-grow pt-20">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-background-dark py-20 border-b border-white/5">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/5 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
                <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-blue-600/5 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4"></div>
            </div>
            <div class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-sm bg-primary/10 border-l-2 border-primary text-primary text-xs font-bold uppercase tracking-widest mb-6">
                            Database Pemandu
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            Daftar <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">Pemandu</span>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            Temukan pemandu berdasarkan divisi, keahlian, dan pengalaman. Bangun jaringan profesional dengan sesama pemandu.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-surface-dark border border-white/10 p-1 mb-12 sticky top-24 z-40 backdrop-blur-md bg-opacity-90 shadow-2xl">
                <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-12 gap-0 divide-y md:divide-y-0 md:divide-x divide-white/10">
                    <div class="md:col-span-5 lg:col-span-6 relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text-dim group-focus-within:text-primary transition-colors">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               class="w-full pl-12 pr-4 py-4 bg-transparent border-none focus:ring-0 text-sm text-white placeholder-text-dim" 
                               placeholder="Cari nama, jabatan, atau keahlian..." type="text"/>
                    </div>
                    <div class="md:col-span-3 lg:col-span-4 relative">
                        <select name="divisi" class="w-full py-4 px-4 bg-transparent border-none text-sm text-text-muted focus:ring-0 cursor-pointer hover:text-white transition-colors appearance-none">
                            <option value="">Semua Divisi</option>
                            <?php foreach($divisi_list as $d): ?>
                            <option value="<?php echo $d['id']; ?>" <?php echo $divisi_id == $d['id'] ? 'selected' : ''; ?>>
                                <?php echo $d['nama_divisi']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-text-dim">
                            <span class="material-symbols-outlined text-sm">expand_more</span>
                        </div>
                    </div>
                    <div class="md:col-span-4 lg:col-span-2 relative">
                        <button type="submit" class="w-full py-4 bg-primary hover:bg-primary-hover text-white text-sm font-bold uppercase tracking-wider transition-all hover:shadow-glow">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Results -->
            <?php if($total > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach($pemandu_paginated as $p): ?>
                <div class="group bg-surface-dark hover:bg-surface-lighter border border-white/5 hover:border-primary/50 transition-all duration-300 flex flex-col relative overflow-hidden">
                    <div class="relative h-64 overflow-hidden bg-surface-lighter">
                        <?php if($p['foto']): ?>
                        <img src="<?php echo UPLOAD_URL . $p['foto']; ?>" alt="<?php echo $p['nama_lengkap']; ?>" 
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-surface-lighter text-4xl font-bold text-white/10 group-hover:text-primary/20 transition-colors">
                            <?php echo substr($p['nama_lengkap'], 0, 2); ?>
                        </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-dark via-transparent to-transparent opacity-90"></div>
                        <?php if($p['nama_divisi']): ?>
                        <div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm p-1.5 rounded-sm border border-white/10 text-white" title="<?php echo $p['nama_divisi']; ?>">
                            <span class="text-xs"><?php echo substr($p['nama_divisi'], 0, 3); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 relative -mt-12 z-10">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 bg-primary/20 border border-primary/30 text-primary text-[10px] uppercase font-bold tracking-wider">
                                <?php echo $p['nama_divisi'] ?? 'Umum'; ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-1 group-hover:text-primary transition-colors"><?php echo $p['nama_lengkap']; ?></h3>
                        <p class="text-sm text-text-muted mb-6 line-clamp-1"><?php echo $p['jabatan'] ?? 'Pemandu'; ?></p>
                        <div class="pt-4 border-t border-white/5 flex gap-0">
                            <a href="pemandu-detail.php?id=<?php echo $p['id']; ?>" class="flex-1 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:text-primary text-left transition-colors flex items-center gap-2 group/btn">
                                Lihat Profil
                                <span class="material-symbols-outlined text-sm group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div class="mt-20 flex items-center justify-center">
                <nav class="flex items-center gap-2">
                    <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&divisi=<?php echo $divisi_id; ?>" 
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-dim hover:text-white hover:bg-white/5 transition-colors">
                        <span class="material-symbols-outlined text-xl">chevron_left</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= min(5, $total_pages); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&divisi=<?php echo $divisi_id; ?>"
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-muted hover:bg-white/5 hover:text-white text-sm font-medium transition-colors <?php echo $i == $page ? 'bg-primary text-white shadow-glow' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if($total_pages > 5): ?>
                    <span class="w-10 h-10 flex items-center justify-center text-text-dim text-sm">...</span>
                    <a href="?page=<?php echo $total_pages; ?>&search=<?php echo urlencode($search); ?>&divisi=<?php echo $divisi_id; ?>"
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-muted hover:bg-white/5 hover:text-white text-sm font-medium transition-colors">
                        <?php echo $total_pages; ?>
                    </a>
                    <?php endif; ?>
                    
                    <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&divisi=<?php echo $divisi_id; ?>"
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-dim hover:text-white hover:bg-white/5 transition-colors">
                        <span class="material-symbols-outlined text-xl">chevron_right</span>
                    </a>
                    <?php endif; ?>
                </nav>
            </div>
            <?php endif; ?>
            
            <?php else: ?>
            <div class="text-center py-20">
                <div class="mb-6">
                    <span class="material-symbols-outlined text-6xl text-gray-600">search_off</span>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Tidak ada hasil ditemukan</h3>
                <p class="text-gray-400 mb-8">Coba gunakan kata kunci yang berbeda atau hapus filter</p>
                <a href="pemandu.php" class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                    <span class="material-symbols-outlined">refresh</span>
                    Tampilkan Semua
                </a>
            </div>
            <?php endif; ?>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>