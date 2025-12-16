<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get filter parameters
$kategori = $_GET['kategori'] ?? '';
$divisi_id = $_GET['divisi'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;

// Build query for pagination
$sql = "SELECT COUNT(*) as total FROM galeri WHERE 1=1";
$params = [];

if ($kategori) {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
}

if ($divisi_id) {
    $sql .= " AND (divisi_id = ? OR divisi_id IS NULL)";
    $params[] = $divisi_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$total = $stmt->fetch()['total'];
$total_pages = ceil($total / $per_page);
$offset = ($page - 1) * $per_page;

// Get filtered galeri
$sql = "SELECT g.*, a.nama_lengkap as admin_nama, d.nama_divisi 
        FROM galeri g 
        LEFT JOIN admin a ON g.dibuat_oleh = a.id 
        LEFT JOIN divisi d ON g.divisi_id = d.id 
        WHERE 1=1";
$params = [];

if ($kategori) {
    $sql .= " AND g.kategori = ?";
    $params[] = $kategori;
}

if ($divisi_id) {
    $sql .= " AND (g.divisi_id = ? OR g.divisi_id IS NULL)";
    $params[] = $divisi_id;
}

$sql .= " ORDER BY g.dibuat_pada DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$galeri = $stmt->fetchAll();

// Get divisi for filter
$divisi_list = getDivisi($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Galeri - Forkom Pemandu</title>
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
                            Dokumentasi Kegiatan
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            Galeri <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">Kegiatan</span>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            Lihat momen-momen berharga, acara, dan kegiatan yang telah kami lakukan bersama. Setiap foto dan video menceritakan kisah persatuan kami.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-surface-dark border border-white/10 p-1 mb-12 sticky top-24 z-40 backdrop-blur-md bg-opacity-90 shadow-2xl">
                <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-12 gap-0 divide-y md:divide-y-0 md:divide-x divide-white/10">
                    <div class="md:col-span-4 lg:col-span-4 relative">
                        <select name="kategori" class="w-full py-4 px-4 bg-transparent border-none text-sm text-text-muted focus:ring-0 cursor-pointer hover:text-white transition-colors appearance-none">
                            <option value="">Semua Kategori</option>
                            <option value="foto" <?php echo $kategori == 'foto' ? 'selected' : ''; ?>>Foto</option>
                            <option value="video" <?php echo $kategori == 'video' ? 'selected' : ''; ?>>Video</option>
                            <option value="dokumentasi" <?php echo $kategori == 'dokumentasi' ? 'selected' : ''; ?>>Dokumentasi</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-text-dim">
                            <span class="material-symbols-outlined text-sm">expand_more</span>
                        </div>
                    </div>
                    
                    <div class="md:col-span-4 lg:col-span-4 relative">
                        <select name="divisi" class="w-full py-4 px-4 bg-transparent border-none text-sm text-text-muted focus:ring-0 cursor-pointer hover:text-white transition-colors appearance-none">
                            <option value="">Semua Divisi</option>
                            <?php foreach($divisi_list as $divisi): ?>
                            <option value="<?php echo $divisi['id']; ?>" <?php echo $divisi_id == $divisi['id'] ? 'selected' : ''; ?>>
                                <?php echo $divisi['nama_divisi']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-text-dim">
                            <span class="material-symbols-outlined text-sm">expand_more</span>
                        </div>
                    </div>
                    
                    <div class="md:col-span-4 lg:col-span-4 relative">
                        <button type="submit" class="w-full py-4 bg-primary hover:bg-primary-hover text-white text-sm font-bold uppercase tracking-wider transition-all hover:shadow-glow">
                            Terapkan Filter
                        </button>
                        <?php if($kategori || $divisi_id): ?>
                        <a href="galeri.php" class="absolute -bottom-12 left-0 text-xs text-primary hover:text-primary-hover mt-2">
                            Reset filter
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Gallery Grid -->
            <?php if(count($galeri) > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach($galeri as $item): ?>
                <div class="group bg-surface-dark hover:bg-surface-lighter border border-white/5 hover:border-primary/50 transition-all duration-300 flex flex-col relative overflow-hidden">
                    <div class="relative aspect-video overflow-hidden">
                        <?php if($item['kategori'] == 'video'): ?>
                        <video src="<?php echo UPLOAD_URL . $item['foto']; ?>" 
                               class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                               poster="<?php echo $item['thumbnail'] ? UPLOAD_URL . $item['thumbnail'] : ''; ?>">
                        </video>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="size-12 rounded-full bg-primary/80 flex items-center justify-center transform scale-100 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-white">play_arrow</span>
                            </div>
                        </div>
                        <?php else: ?>
                        <img src="<?php echo UPLOAD_URL . ($item['thumbnail'] ?: $item['foto']); ?>" 
                             alt="<?php echo $item['judul']; ?>"
                             class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity scale-100 group-hover:scale-105 transition-transform duration-500">
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-dark via-transparent to-transparent opacity-90"></div>
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-1 bg-black/60 text-xs font-medium text-white rounded">
                                <?php echo ucfirst($item['kategori']); ?>
                            </span>
                        </div>
                        <?php if($item['nama_divisi']): ?>
                        <div class="absolute top-3 left-3">
                            <span class="px-2 py-1 bg-primary/80 text-xs font-medium text-white rounded">
                                <?php echo $item['nama_divisi']; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-primary transition-colors line-clamp-2">
                            <?php echo $item['judul']; ?>
                        </h3>
                        <p class="text-sm text-text-muted mb-4 line-clamp-2 flex-1">
                            <?php echo $item['deskripsi']; ?>
                        </p>
                        <div class="pt-4 border-t border-white/5 flex items-center justify-between">
                            <div class="text-xs text-text-dim">
                                <?php echo date('d M Y', strtotime($item['dibuat_pada'])); ?>
                            </div>
                            <button onclick="openGalleryModal(<?php echo $item['id']; ?>)" 
                                    class="text-xs font-semibold uppercase tracking-wider text-white hover:text-primary transition-colors flex items-center gap-1 group/btn">
                                Lihat
                                <span class="material-symbols-outlined text-sm group-hover/btn:translate-x-0.5 transition-transform">arrow_forward</span>
                            </button>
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
                    <a href="?page=<?php echo $page-1; ?>&kategori=<?php echo $kategori; ?>&divisi=<?php echo $divisi_id; ?>" 
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-dim hover:text-white hover:bg-white/5 transition-colors">
                        <span class="material-symbols-outlined text-xl">chevron_left</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= min(5, $total_pages); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&kategori=<?php echo $kategori; ?>&divisi=<?php echo $divisi_id; ?>"
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-muted hover:bg-white/5 hover:text-white text-sm font-medium transition-colors <?php echo $i == $page ? 'bg-primary text-white shadow-glow' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if($total_pages > 5): ?>
                    <span class="w-10 h-10 flex items-center justify-center text-text-dim text-sm">...</span>
                    <a href="?page=<?php echo $total_pages; ?>&kategori=<?php echo $kategori; ?>&divisi=<?php echo $divisi_id; ?>"
                       class="w-10 h-10 flex items-center justify-center rounded-sm text-text-muted hover:bg-white/5 hover:text-white text-sm font-medium transition-colors">
                        <?php echo $total_pages; ?>
                    </a>
                    <?php endif; ?>
                    
                    <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo $page+1; ?>&kategori=<?php echo $kategori; ?>&divisi=<?php echo $divisi_id; ?>"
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
                    <span class="material-symbols-outlined text-6xl text-gray-600">photo_library</span>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Tidak ada galeri ditemukan</h3>
                <p class="text-gray-400 mb-8">Coba gunakan filter yang berbeda</p>
                <a href="galeri.php" class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                    <span class="material-symbols-outlined">refresh</span>
                    Tampilkan Semua
                </a>
            </div>
            <?php endif; ?>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- Gallery Modal -->
    <div id="gallery-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90">
        <div class="relative w-full max-w-6xl max-h-[90vh] bg-surface-dark rounded-xl border border-white/10 overflow-hidden">
            <button onclick="closeGalleryModal()" class="absolute top-4 right-4 z-10 size-10 flex items-center justify-center bg-black/50 text-white rounded-full hover:bg-black/80 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
            
            <div id="gallery-modal-content" class="h-full overflow-y-auto p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
    
    <script>
    function openGalleryModal(id) {
        fetch('ajax/get-gallery-item.php?id=' + id)
            .then(response => response.text())
            .then(html => {
                document.getElementById('gallery-modal-content').innerHTML = html;
                document.getElementById('gallery-modal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            })
            .catch(error => {
                console.error('Error loading gallery item:', error);
                alert('Gagal memuat detail galeri');
            });
    }
    
    function closeGalleryModal() {
        document.getElementById('gallery-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    
    // Close modal when clicking outside
    document.getElementById('gallery-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeGalleryModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeGalleryModal();
        }
    });
    </script>
</body>
</html>