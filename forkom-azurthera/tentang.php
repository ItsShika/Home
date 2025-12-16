<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$settings = getSettings($pdo);
$divisi = getDivisi($pdo);
$total_pemandu = $pdo->query("SELECT COUNT(*) as total FROM pemandu WHERE status = 'aktif'")->fetch()['total'];
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Tentang Kami - <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></title>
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
                            Tentang Kami
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-400 block">Membangun Jaringan, Menguatkan Ikatan</span>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            <?php echo $settings['deskripsi_singkat'] ?? 'Forum komunikasi pemandu sebagai wadah silaturahmi dan pengembangan profesional'; ?>
                        </p>
                    </div>
                    <div class="relative">
                        <div class="aspect-square rounded-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center p-8">
                            <span class="material-symbols-outlined text-[120px] text-primary/30">groups</span>
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 rounded-full bg-gradient-to-br from-blue-500/10 to-cyan-500/10 blur-xl"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-5xl font-bold text-white mb-2"><?php echo $total_pemandu; ?>+</div>
                    <div class="text-sm text-text-muted uppercase tracking-wider">Pemandu Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold text-white mb-2"><?php echo count($divisi); ?>+</div>
                    <div class="text-sm text-text-muted uppercase tracking-wider">Divisi/Angkatan</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold text-white mb-2">5+</div>
                    <div class="text-sm text-text-muted uppercase tracking-wider">Tahun Berdiri</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold text-white mb-2">50+</div>
                    <div class="text-sm text-text-muted uppercase tracking-wider">Kegiatan/Tahun</div>
                </div>
            </div>
        </div>

        <!-- About Content -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-12">
                    <!-- Visi Misi -->
                    <section class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-3xl font-bold text-white mb-8 pb-4 border-b border-white/10">Visi & Misi</h3>
                        <div class="space-y-8">
                            <div>
                                <h4 class="text-xl font-bold text-primary mb-4 flex items-center gap-2">
                                    <span class="material-symbols-outlined">visibility</span>
                                    Visi
                                </h4>
                                <p class="text-text-muted leading-relaxed">
                                    Menjadi wadah utama yang menghubungkan seluruh pemandu dalam jaringan profesional yang solid, 
                                    mendukung pengembangan karir, dan melestarikan nilai-nilai kekeluargaan di antara sesama pemandu.
                                </p>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-primary mb-4 flex items-center gap-2">
                                    <span class="material-symbols-outlined">flag</span>
                                    Misi
                                </h4>
                                <ul class="space-y-4 text-text-muted">
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>Membangun dan memelihara jaringan komunikasi yang efektif antar pemandu</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>Menyelenggarakan program pengembangan kapasitas dan kompetensi pemandu</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>Memfasilitasi pertukaran informasi dan peluang karir bagi anggota</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>Mengembangkan sistem database pemandu yang terintegrasi dan mudah diakses</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>Menjalin kerjasama dengan berbagai stakeholder untuk kemajuan bersama</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <!-- Sejarah -->
                    <section class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-3xl font-bold text-white mb-8 pb-4 border-b border-white/10">Sejarah Berdiri</h3>
                        <div class="space-y-6">
                            <p class="text-text-muted leading-relaxed">
                                <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?> didirikan pada tahun 2019 sebagai respons 
                                terhadap kebutuhan akan wadah komunikasi yang lebih terstruktur bagi para pemandu. 
                                Berawal dari kelompok kecil yang terdiri dari 10 orang pemandu senior, organisasi ini 
                                berkembang pesat menjadi komunitas dengan ratusan anggota dari berbagai latar belakang 
                                dan spesialisasi.
                            </p>
                            <p class="text-text-muted leading-relaxed">
                                Pada tahun 2021, kami meluncurkan platform digital pertama untuk memfasilitasi komunikasi 
                                dan berbagi informasi. Platform ini terus berkembang dengan fitur-fitur canggih yang 
                                memungkinkan anggota untuk terhubung, belajar, dan berkembang bersama.
                            </p>
                            <p class="text-text-muted leading-relaxed">
                                Hingga saat ini, <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?> telah 
                                menyelenggarakan lebih dari 200 kegiatan, melibatkan ribuan pemandu, dan menjalin kerjasama 
                                dengan berbagai institusi pendidikan dan profesional.
                            </p>
                        </div>
                    </section>

                    <!-- Struktur Organisasi -->
                    <section class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-3xl font-bold text-white mb-8 pb-4 border-b border-white/10">Struktur Organisasi</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-surface-lighter border border-white/5 p-6 rounded-lg">
                                <h4 class="text-lg font-bold text-white mb-3">Dewan Pembina</h4>
                                <p class="text-text-muted text-sm">
                                    Bertanggung jawab memberikan arahan strategis dan kebijakan organisasi.
                                </p>
                            </div>
                            <div class="bg-surface-lighter border border-white/5 p-6 rounded-lg">
                                <h4 class="text-lg font-bold text-white mb-3">Ketua Umum</h4>
                                <p class="text-text-muted text-sm">
                                    Memimpin organisasi dan mewakili organisasi di forum eksternal.
                                </p>
                            </div>
                            <div class="bg-surface-lighter border border-white/5 p-6 rounded-lg">
                                <h4 class="text-lg font-bold text-white mb-3">Sekretaris</h4>
                                <p class="text-text-muted text-sm">
                                    Mengelola administrasi, dokumentasi, dan korespondensi organisasi.
                                </p>
                            </div>
                            <div class="bg-surface-lighter border border-white/5 p-6 rounded-lg">
                                <h4 class="text-lg font-bold text-white mb-3">Bendahara</h4>
                                <p class="text-text-muted text-sm">
                                    Mengelola keuangan dan aset organisasi secara transparan.
                                </p>
                            </div>
                            <div class="bg-surface-lighter border border-white/5 p-6 rounded-lg md:col-span-2">
                                <h4 class="text-lg font-bold text-white mb-3">Divisi-Divisi</h4>
                                <p class="text-text-muted text-sm">
                                    Terdiri dari divisi program, humas, IT, dan kaderisasi yang masing-masing 
                                    memiliki koordinator dan anggota.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Divisi/Angkatan -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-6">
                        <h4 class="text-xl font-bold text-white mb-6 pb-3 border-b border-white/10">Divisi & Angkatan</h4>
                        <div class="space-y-4">
                            <?php foreach($divisi as $d): ?>
                            <div class="flex items-center justify-between p-3 rounded-lg border border-white/5 hover:border-primary/30 transition-colors">
                                <div>
                                    <h5 class="font-medium text-white"><?php echo $d['nama_divisi']; ?></h5>
                                    <?php if($d['tahun_angkatan']): ?>
                                    <p class="text-xs text-text-muted">Angkatan <?php echo $d['tahun_angkatan']; ?></p>
                                    <?php endif; ?>
                                </div>
                                <a href="divisi.php?id=<?php echo $d['id']; ?>" class="text-primary hover:text-primary-hover">
                                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="divisi.php" class="mt-6 block text-center py-3 border border-white/10 hover:border-primary hover:text-primary rounded-lg transition-colors">
                            Lihat Semua Divisi
                        </a>
                    </div>

                    <!-- Kontak -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-6">
                        <h4 class="text-xl font-bold text-white mb-6 pb-3 border-b border-white/10">Kontak Kami</h4>
                        <div class="space-y-4">
                            <?php if($settings['alamat']): ?>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                                <div>
                                    <p class="text-sm font-medium text-white">Alamat</p>
                                    <p class="text-sm text-text-muted"><?php echo $settings['alamat']; ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($settings['telepon']): ?>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary mt-1">phone</span>
                                <div>
                                    <p class="text-sm font-medium text-white">Telepon</p>
                                    <p class="text-sm text-text-muted"><?php echo $settings['telepon']; ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($settings['email']): ?>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary mt-1">mail</span>
                                <div>
                                    <p class="text-sm font-medium text-white">Email</p>
                                    <p class="text-sm text-text-muted"><?php echo $settings['email']; ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <a href="kontak.php" class="mt-6 block text-center py-3 bg-primary hover:bg-primary-hover text-white rounded-lg transition-colors">
                            Hubungi Kami
                        </a>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-6">
                        <h4 class="text-xl font-bold text-white mb-6 pb-3 border-b border-white/10">Media Sosial</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <?php if($settings['facebook']): ?>
                            <a href="<?php echo $settings['facebook']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-3 rounded-lg border border-white/5 hover:border-blue-600 hover:bg-blue-600/10 transition-colors">
                                <span class="material-symbols-outlined text-blue-400">facebook</span>
                                <span class="text-sm font-medium text-white">Facebook</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['instagram']): ?>
                            <a href="<?php echo $settings['instagram']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-3 rounded-lg border border-white/5 hover:border-pink-600 hover:bg-pink-600/10 transition-colors">
                                <span class="material-symbols-outlined text-pink-400">photo_camera</span>
                                <span class="text-sm font-medium text-white">Instagram</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['linkedin']): ?>
                            <a href="<?php echo $settings['linkedin']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-3 rounded-lg border border-white/5 hover:border-blue-700 hover:bg-blue-700/10 transition-colors">
                                <span class="material-symbols-outlined text-blue-300">linkedin</span>
                                <span class="text-sm font-medium text-white">LinkedIn</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['twitter']): ?>
                            <a href="<?php echo $settings['twitter']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-3 rounded-lg border border-white/5 hover:border-sky-500 hover:bg-sky-500/10 transition-colors">
                                <span class="material-symbols-outlined text-sky-400">twitter</span>
                                <span class="text-sm font-medium text-white">Twitter/X</span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Values Section -->
            <div class="mt-20">
                <h3 class="text-3xl font-bold text-white mb-12 text-center">Nilai-Nilai Kami</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8 text-center hover:border-primary/50 transition-colors">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-3xl">handshake</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-4">Kolaborasi</h4>
                        <p class="text-text-muted">
                            Kami percaya kekuatan terbesar ada dalam kerja sama dan sinergi antar anggota.
                        </p>
                    </div>
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8 text-center hover:border-primary/50 transition-colors">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-3xl">school</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-4">Pengembangan</h4>
                        <p class="text-text-muted">
                            Komitmen untuk terus belajar dan berkembang baik secara profesional maupun personal.
                        </p>
                    </div>
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8 text-center hover:border-primary/50 transition-colors">
                        <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6">
                            <span class="material-symbols-outlined text-primary text-3xl">diversity</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-4">Inklusivitas</h4>
                        <p class="text-text-muted">
                            Membuka pintu untuk semua pemandu dari berbagai latar belakang dan pengalaman.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>