<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get specific divisi or all divisi
$id = $_GET['id'] ?? 0;

if ($id) {
    // Get specific divisi
    $stmt = $pdo->prepare("SELECT * FROM divisi WHERE id = ? AND status = 'aktif'");
    $stmt->execute([$id]);
    $divisi = $stmt->fetch();
    
    if (!$divisi) {
        header('Location: 404.php');
        exit();
    }
    
    // Get pemandu in this divisi
    $stmt = $pdo->prepare("SELECT * FROM pemandu WHERE divisi_id = ? AND status = 'aktif' ORDER BY urutan ASC, nama_lengkap ASC");
    $stmt->execute([$id]);
    $pemandu_divisi = $stmt->fetchAll();
    
    // Get total pemandu in divisi
    $total_pemandu = count($pemandu_divisi);
    
} else {
    // Get all divisi
    $divisi_list = getDivisi($pdo);
}
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>
        <?php 
        if ($id) {
            echo $divisi['nama_divisi'] . ' - Divisi';
        } else {
            echo 'Divisi & Angkatan';
        }
        ?> - Forkom Pemandu
    </title>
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
        <?php if ($id): ?>
        <!-- Single Divisi Page -->
        
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-background-dark py-20 border-b border-white/5">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/5 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
                <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-blue-600/5 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4"></div>
            </div>
            <div class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <a href="divisi.php" class="inline-flex items-center gap-2 text-text-muted hover:text-white mb-6 text-sm transition-colors">
                            <span class="material-symbols-outlined text-sm">arrow_back</span>
                            Kembali ke Semua Divisi
                        </a>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-sm bg-primary/10 border-l-2 border-primary text-primary text-xs font-bold uppercase tracking-widest mb-6">
                            Divisi <?php echo $divisi['nama_divisi']; ?>
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            <?php echo $divisi['nama_divisi']; ?>
                            <?php if($divisi['tahun_angkatan']): ?>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500 block">Angkatan <?php echo $divisi['tahun_angkatan']; ?></span>
                            <?php endif; ?>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            <?php echo $divisi['deskripsi'] ?? 'Divisi ini terdiri dari pemandu-pemandu terbaik dengan berbagai keahlian dan pengalaman.'; ?>
                        </p>
                        
                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <div class="flex items-center gap-3">
                                <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary">groups</span>
                                </div>
                                <div>
                                    <p class="text-2xl font-bold text-white"><?php echo $total_pemandu; ?></p>
                                    <p class="text-xs text-text-muted uppercase tracking-wider">Pemandu</p>
                                </div>
                            </div>
                            
                            <?php if($divisi['tahun_angkatan']): ?>
                            <div class="flex items-center gap-3">
                                <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary">calendar_today</span>
                                </div>
                                <div>
                                    <p class="text-2xl font-bold text-white"><?php echo $divisi['tahun_angkatan']; ?></p>
                                    <p class="text-xs text-text-muted uppercase tracking-wider">Angkatan</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($divisi['logo']): ?>
                    <div class="relative flex justify-center">
                        <div class="size-64 rounded-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center p-8 border-8 border-surface-dark">
                            <img src="<?php echo UPLOAD_URL . $divisi['logo']; ?>" alt="<?php echo $divisi['nama_divisi']; ?>" 
                                 class="max-w-full max-h-full object-contain">
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 rounded-full bg-gradient-to-br from-blue-500/10 to-cyan-500/10 blur-xl"></div>
                    </div>
                    <?php else: ?>
                    <div class="relative flex justify-center">
                        <div class="size-64 rounded-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center p-8 border-8 border-surface-dark">
                            <span class="material-symbols-outlined text-[100px] text-primary/30">category</span>
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 rounded-full bg-gradient-to-br from-blue-500/10 to-cyan-500/10 blur-xl"></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Pemandu in Divisi -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="mb-12">
                <h3 class="text-3xl font-bold text-white mb-4">Anggota Divisi</h3>
                <div class="h-1 w-20 bg-primary rounded-full"></div>
            </div>
            
            <?php if($total_pemandu > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach($pemandu_divisi as $pemandu): ?>
                <div class="group bg-surface-dark hover:bg-surface-lighter border border-white/5 hover:border-primary/50 transition-all duration-300 flex flex-col relative overflow-hidden">
                    <div class="relative h-64 overflow-hidden bg-surface-lighter">
                        <?php if($pemandu['foto']): ?>
                        <img src="<?php echo UPLOAD_URL . $pemandu['foto']; ?>" alt="<?php echo $pemandu['nama_lengkap']; ?>" 
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-surface-lighter text-4xl font-bold text-white/10 group-hover:text-primary/20 transition-colors">
                            <?php echo substr($pemandu['nama_lengkap'], 0, 2); ?>
                        </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-dark via-transparent to-transparent opacity-90"></div>
                    </div>
                    <div class="p-6 relative -mt-12 z-10">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 bg-primary/20 border border-primary/30 text-primary text-[10px] uppercase font-bold tracking-wider">
                                <?php echo $divisi['nama_divisi']; ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-1 group-hover:text-primary transition-colors"><?php echo $pemandu['nama_lengkap']; ?></h3>
                        <p class="text-sm text-text-muted mb-6 line-clamp-1"><?php echo $pemandu['jabatan'] ?? 'Pemandu'; ?></p>
                        <div class="pt-4 border-t border-white/5 flex gap-0">
                            <a href="pemandu-detail.php?id=<?php echo $pemandu['id']; ?>" class="flex-1 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:text-primary text-left transition-colors flex items-center gap-2 group/btn">
                                Lihat Profil
                                <span class="material-symbols-outlined text-sm group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-12 p-6 bg-surface-dark border border-white/5 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-text-muted">Total anggota dalam divisi ini:</p>
                        <p class="text-2xl font-bold text-white"><?php echo $total_pemandu; ?> Pemandu</p>
                    </div>
                    <a href="pemandu.php?divisi=<?php echo $id; ?>" class="px-6 py-3 bg-primary hover:bg-primary-hover text-white font-semibold rounded-lg transition-colors">
                        Lihat Semua
                    </a>
                </div>
            </div>
            
            <?php else: ?>
            <div class="text-center py-16 bg-surface-dark rounded-xl border border-white/10">
                <div class="mb-4">
                    <span class="material-symbols-outlined text-6xl text-gray-600">group</span>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Belum ada pemandu dalam divisi ini</h3>
                <p class="text-gray-400 mb-6">Data pemandu untuk divisi ini sedang dalam proses pengumpulan</p>
                <a href="pemandu.php" class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                    <span class="material-symbols-outlined">search</span>
                    Cari Pemandu Lainnya
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Other Divisi -->
        <?php 
        // Get other divisi
        $stmt = $pdo->prepare("SELECT * FROM divisi WHERE id != ? AND status = 'aktif' ORDER BY urutan ASC LIMIT 4");
        $stmt->execute([$id]);
        $other_divisi = $stmt->fetchAll();
        
        if (count($other_divisi) > 0):
        ?>
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="mb-12">
                <h3 class="text-3xl font-bold text-white mb-4">Divisi Lainnya</h3>
                <div class="h-1 w-20 bg-primary rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach($other_divisi as $other): ?>
                <a href="divisi.php?id=<?php echo $other['id']; ?>" 
                   class="group bg-surface-dark hover:bg-surface-lighter border border-white/5 hover:border-primary/50 rounded-xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-4">
                        <?php if($other['logo']): ?>
                        <div class="size-12 rounded-lg bg-primary/10 p-2">
                            <img src="<?php echo UPLOAD_URL . $other['logo']; ?>" alt="<?php echo $other['nama_divisi']; ?>" 
                                 class="w-full h-full object-contain">
                        </div>
                        <?php else: ?>
                        <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">category</span>
                        </div>
                        <?php endif; ?>
                        <div>
                            <h4 class="font-bold text-white group-hover:text-primary"><?php echo $other['nama_divisi']; ?></h4>
                            <?php if($other['tahun_angkatan']): ?>
                            <p class="text-xs text-text-muted">Angkatan <?php echo $other['tahun_angkatan']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-sm text-text-muted line-clamp-2 mb-4"><?php echo $other['deskripsi'] ?? ''; ?></p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-primary font-semibold">Lihat Detail</span>
                        <span class="material-symbols-outlined text-primary text-sm transform group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-8 text-center">
                <a href="divisi.php" class="inline-flex items-center gap-2 px-6 py-3 border border-white/20 hover:border-primary hover:text-primary rounded-lg transition-colors">
                    <span class="material-symbols-outlined">list</span>
                    Lihat Semua Divisi
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- All Divisi Page -->
        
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
                            Struktur Organisasi
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            Divisi & <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">Angkatan</span>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            Temukan divisi dan angkatan yang sesuai dengan minat, keahlian, atau tahun bergabung Anda. 
                            Setiap divisi memiliki fokus dan karakteristik uniknya sendiri.
                        </p>
                    </div>
                    <div class="relative">
                        <div class="aspect-square rounded-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center p-8">
                            <span class="material-symbols-outlined text-[120px] text-primary/30">account_tree</span>
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 rounded-full bg-gradient-to-br from-blue-500/10 to-cyan-500/10 blur-xl"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Divisi -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <?php if(count($divisi_list) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php foreach($divisi_list as $div): 
                    // Get count of pemandu in this divisi
                    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pemandu WHERE divisi_id = ? AND status = 'aktif'");
                    $stmt->execute([$div['id']]);
                    $pemandu_count = $stmt->fetch()['total'];
                ?>
                <div class="group bg-surface-dark hover:bg-surface-lighter border border-white/5 hover:border-primary/50 rounded-xl p-8 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between mb-6">
                        <?php if($div['logo']): ?>
                        <div class="size-14 rounded-xl bg-primary/10 p-3 flex items-center justify-center">
                            <img src="<?php echo UPLOAD_URL . $div['logo']; ?>" alt="<?php echo $div['nama_divisi']; ?>" 
                                 class="max-w-full max-h-full object-contain">
                        </div>
                        <?php else: ?>
                        <div class="size-14 rounded-xl bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-2xl">category</span>
                        </div>
                        <?php endif; ?>
                        
                        <span class="text-xs font-bold px-2 py-1 rounded bg-primary/10 text-primary">
                            <?php echo $pemandu_count; ?> Anggota
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-primary transition-colors"><?php echo $div['nama_divisi']; ?></h3>
                    
                    <?php if($div['tahun_angkatan']): ?>
                    <div class="mb-4">
                        <span class="inline-flex items-center gap-1 text-sm text-text-muted">
                            <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                            Angkatan <?php echo $div['tahun_angkatan']; ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($div['deskripsi']): ?>
                    <p class="text-sm text-text-muted mb-6 line-clamp-3"><?php echo $div['deskripsi']; ?></p>
                    <?php endif; ?>
                    
                    <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                        <a href="divisi.php?id=<?php echo $div['id']; ?>" 
                           class="text-sm font-semibold text-primary hover:text-primary-hover transition-colors flex items-center gap-2">
                            Lihat Detail
                            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                        
                        <a href="pemandu.php?divisi=<?php echo $div['id']; ?>" 
                           class="text-xs text-text-muted hover:text-white transition-colors">
                            Lihat Anggota
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-16 p-8 bg-surface-dark border border-white/5 rounded-xl">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-primary mb-2"><?php echo count($divisi_list); ?></div>
                        <div class="text-sm text-text-muted uppercase tracking-wider">Total Divisi</div>
                    </div>
                    <div class="text-center">
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM pemandu WHERE status = 'aktif'");
                        $total_pemandu_all = $stmt->fetch()['total'];
                        ?>
                        <div class="text-4xl font-bold text-primary mb-2"><?php echo $total_pemandu_all; ?>+</div>
                        <div class="text-sm text-text-muted uppercase tracking-wider">Total Pemandu</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-primary mb-2">5+</div>
                        <div class="text-sm text-text-muted uppercase tracking-wider">Tahun Aktif</div>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            <div class="text-center py-20">
                <div class="mb-6">
                    <span class="material-symbols-outlined text-6xl text-gray-600">folder_off</span>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Belum ada data divisi</h3>
                <p class="text-gray-400 mb-8">Data divisi sedang dalam proses pengumpulan</p>
                <a href="index.php" class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                    <span class="material-symbols-outlined">home</span>
                    Kembali ke Beranda
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- How to Join -->
        <div class="bg-surface-dark border-y border-white/5 py-20">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-white mb-4">Bagaimana Bergabung dengan Divisi?</h3>
                    <p class="text-text-muted max-w-2xl mx-auto">Ikuti langkah-langkah sederhana ini untuk menjadi bagian dari divisi yang sesuai dengan minat Anda</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-2xl">search</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Cari Divisi</h4>
                        <p class="text-text-muted text-sm">Telusuri berbagai divisi yang tersedia dan pilih yang paling sesuai dengan minat Anda</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-2xl">contact_page</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Isi Formulir</h4>
                        <p class="text-text-muted text-sm">Lengkapi formulir pendaftaran dengan data diri dan pengalaman yang relevan</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Proses Seleksi</h4>
                        <p class="text-text-muted text-sm">Tim kami akan meninjau aplikasi Anda dan menghubungi untuk proses selanjutnya</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-2xl">check_circle</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Mulai Berkontribusi</h4>
                        <p class="text-text-muted text-sm">Setelah diterima, Anda dapat mulai berkontribusi dalam kegiatan divisi</p>
                    </div>
                </div>
                
                <div class="mt-12 text-center">
                    <a href="kontak.php" class="inline-flex items-center gap-2 px-8 py-4 bg-primary hover:bg-primary-hover text-white font-bold rounded-lg transition-all hover:shadow-glow">
                        <span class="material-symbols-outlined">mail</span>
                        Tanya tentang Pendaftaran
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>