<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$settings = getSettings($pdo);

// Handle contact form submission
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $subjek = trim($_POST['subjek']);
    $pesan = trim($_POST['pesan']);
    
    // Validation
    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        $error_msg = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Format email tidak valid!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $email, $subjek, $pesan]);
            
            $success_msg = 'Pesan Anda berhasil dikirim! Kami akan membalas secepatnya.';
            
            // Clear form
            $_POST = [];
            
        } catch (PDOException $e) {
            $error_msg = 'Terjadi kesalahan sistem. Silakan coba lagi nanti.';
            error_log("Contact form error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kontak Kami - <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></title>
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
                            Hubungi Kami
                        </span>
                        <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6 leading-[1.1]">
                            Mari <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">Terhubung</span>
                        </h2>
                        <p class="text-text-muted text-lg max-w-lg font-light leading-relaxed border-l border-white/10 pl-6">
                            Punya pertanyaan, saran, atau ingin bergabung dengan kami? Jangan ragu untuk menghubungi tim kami.
                            Kami siap membantu dan merespons secepat mungkin.
                        </p>
                    </div>
                    <div class="relative">
                        <div class="aspect-square rounded-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center p-8">
                            <span class="material-symbols-outlined text-[120px] text-primary/30">contact_mail</span>
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 rounded-full bg-gradient-to-br from-blue-500/10 to-cyan-500/10 blur-xl"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Content -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Contact Cards -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white mb-8 pb-4 border-b border-white/10">Informasi Kontak</h3>
                        
                        <div class="space-y-6">
                            <?php if($settings['alamat']): ?>
                            <div class="flex items-start gap-4">
                                <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary">location_on</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Alamat</h4>
                                    <p class="text-text-muted"><?php echo $settings['alamat']; ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($settings['telepon']): ?>
                            <div class="flex items-start gap-4">
                                <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary">phone</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Telepon</h4>
                                    <p class="text-text-muted"><?php echo $settings['telepon']; ?></p>
                                    <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $settings['telepon']); ?>" 
                                       class="text-sm text-primary hover:text-primary-hover mt-1 inline-block">
                                        Hubungi Sekarang
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($settings['email']): ?>
                            <div class="flex items-start gap-4">
                                <div class="size-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary">mail</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Email</h4>
                                    <p class="text-text-muted"><?php echo $settings['email']; ?></p>
                                    <a href="mailto:<?php echo $settings['email']; ?>" 
                                       class="text-sm text-primary hover:text-primary-hover mt-1 inline-block">
                                        Kirim Email
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white mb-8 pb-4 border-b border-white/10">Jam Operasional</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-white/5">
                                <span class="text-text-muted">Senin - Jumat</span>
                                <span class="font-medium text-white">08:00 - 17:00</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-white/5">
                                <span class="text-text-muted">Sabtu</span>
                                <span class="font-medium text-white">09:00 - 15:00</span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="text-text-muted">Minggu & Hari Libur</span>
                                <span class="font-medium text-white">Tutup</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 p-4 bg-primary/10 border border-primary/20 rounded-lg">
                            <p class="text-sm text-primary">
                                <span class="font-bold">Catatan:</span> Untuk pertanyaan mendesak di luar jam operasional, 
                                silakan kirim email atau isi formulir kontak.
                            </p>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white mb-8 pb-4 border-b border-white/10">Media Sosial</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <?php if($settings['facebook']): ?>
                            <a href="<?php echo $settings['facebook']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-4 rounded-lg border border-white/5 hover:border-blue-600 hover:bg-blue-600/10 transition-colors">
                                <span class="material-symbols-outlined text-blue-400">facebook</span>
                                <span class="font-medium text-white">Facebook</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['instagram']): ?>
                            <a href="<?php echo $settings['instagram']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-4 rounded-lg border border-white/5 hover:border-pink-600 hover:bg-pink-600/10 transition-colors">
                                <span class="material-symbols-outlined text-pink-400">photo_camera</span>
                                <span class="font-medium text-white">Instagram</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['linkedin']): ?>
                            <a href="<?php echo $settings['linkedin']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-4 rounded-lg border border-white/5 hover:border-blue-700 hover:bg-blue-700/10 transition-colors">
                                <span class="material-symbols-outlined text-blue-300">linkedin</span>
                                <span class="font-medium text-white">LinkedIn</span>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($settings['twitter']): ?>
                            <a href="<?php echo $settings['twitter']; ?>" target="_blank" 
                               class="flex items-center justify-center gap-2 p-4 rounded-lg border border-white/5 hover:border-sky-500 hover:bg-sky-500/10 transition-colors">
                                <span class="material-symbols-outlined text-sky-400">twitter</span>
                                <span class="font-medium text-white">Twitter/X</span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white mb-8 pb-4 border-b border-white/10">Kirim Pesan</h3>
                        
                        <!-- Messages -->
                        <?php if($success_msg): ?>
                        <div class="mb-8 p-4 bg-green-500/10 border border-green-500/30 rounded-lg">
                            <div class="flex items-center gap-3 text-green-400">
                                <span class="material-symbols-outlined">check_circle</span>
                                <p class="font-medium"><?php echo $success_msg; ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($error_msg): ?>
                        <div class="mb-8 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                            <div class="flex items-center gap-3 text-red-400">
                                <span class="material-symbols-outlined">error</span>
                                <p class="font-medium"><?php echo $error_msg; ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="nama" class="block text-sm font-medium text-gray-300 mb-2">
                                        Nama Lengkap <span class="text-red-400">*</span>
                                    </label>
                                    <input type="text" id="nama" name="nama" required 
                                           value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                           placeholder="Masukkan nama lengkap Anda">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                        Email <span class="text-red-400">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                           class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                           placeholder="nama@email.com">
                                </div>
                            </div>
                            
                            <div>
                                <label for="subjek" class="block text-sm font-medium text-gray-300 mb-2">
                                    Subjek <span class="text-red-400">*</span>
                                </label>
                                <input type="text" id="subjek" name="subjek" required 
                                       value="<?php echo htmlspecialchars($_POST['subjek'] ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                       placeholder="Apa yang ingin Anda tanyakan?">
                            </div>
                            
                            <div>
                                <label for="pesan" class="block text-sm font-medium text-gray-300 mb-2">
                                    Pesan <span class="text-red-400">*</span>
                                </label>
                                <textarea id="pesan" name="pesan" rows="6" required
                                          class="w-full px-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none"
                                          placeholder="Tulis pesan Anda di sini..."><?php echo htmlspecialchars($_POST['pesan'] ?? ''); ?></textarea>
                                <div class="mt-2 text-sm text-text-muted flex justify-between">
                                    <span>Pastikan pesan Anda jelas dan detail</span>
                                    <span id="charCount">0/2000 karakter</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <button type="submit" name="submit_contact" 
                                        class="px-8 py-4 bg-primary hover:bg-primary-hover text-white font-bold rounded-lg transition-all hover:shadow-glow">
                                    <span class="flex items-center gap-2">
                                        <span class="material-symbols-outlined">send</span>
                                        Kirim Pesan
                                    </span>
                                </button>
                                
                                <button type="reset" 
                                        class="px-6 py-4 border border-white/20 hover:bg-white/5 text-white font-medium rounded-lg transition-colors">
                                    Reset Form
                                </button>
                            </div>
                            
                            <div class="mt-8 p-4 bg-surface-lighter border border-white/10 rounded-lg">
                                <p class="text-sm text-text-muted">
                                    <span class="font-bold text-white">Catatan:</span> 
                                    Kami berkomitmen untuk membalas semua pesan dalam waktu 1-2 hari kerja. 
                                    Untuk pertanyaan mendesak, silakan hubungi kami via telepon.
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- FAQ Section -->
                    <div class="mt-12 bg-surface-dark border border-white/5 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white mb-8 pb-4 border-b border-white/10">
                            Pertanyaan yang Sering Diajukan
                        </h3>
                        
                        <div class="space-y-6">
                            <div class="border-b border-white/10 pb-6">
                                <button onclick="toggleFAQ(1)" class="flex items-center justify-between w-full text-left">
                                    <h4 class="text-lg font-bold text-white">Bagaimana cara bergabung dengan <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?>?</h4>
                                    <span class="material-symbols-outlined text-text-muted transition-transform" id="faq-icon-1">expand_more</span>
                                </button>
                                <div id="faq-content-1" class="hidden mt-4">
                                    <p class="text-text-muted">
                                        Untuk bergabung, Anda bisa mengisi formulir pendaftaran online melalui website kami 
                                        atau menghubungi divisi kaderisasi. Persyaratan termasuk memiliki pengalaman sebagai 
                                        pemandu minimal 1 tahun dan rekomendasi dari 2 anggota aktif.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="border-b border-white/10 pb-6">
                                <button onclick="toggleFAQ(2)" class="flex items-center justify-between w-full text-left">
                                    <h4 class="text-lg font-bold text-white">Apakah ada biaya keanggotaan?</h4>
                                    <span class="material-symbols-outlined text-text-muted transition-transform" id="faq-icon-2">expand_more</span>
                                </button>
                                <div id="faq-content-2" class="hidden mt-4">
                                    <p class="text-text-muted">
                                        Ya, terdapat iuran keanggotaan tahunan sebesar Rp 150.000. Biaya ini digunakan untuk 
                                        operasional organisasi, kegiatan rutin, dan pengembangan program. Terdapat juga 
                                        biaya pendaftaran awal sebesar Rp 100.000 untuk anggota baru.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="border-b border-white/10 pb-6">
                                <button onclick="toggleFAQ(3)" class="flex items-center justify-between w-full text-left">
                                    <h4 class="text-lg font-bold text-white">Apa saja manfaat menjadi anggota?</h4>
                                    <span class="material-symbols-outlined text-text-muted transition-transform" id="faq-icon-3">expand_more</span>
                                </button>
                                <div id="faq-content-3" class="hidden mt-4">
                                    <p class="text-text-muted">
                                        Anggota mendapatkan akses ke berbagai manfaat termasuk: pelatihan dan workshop berkala, 
                                        jaringan profesional dengan pemandu lain, kesempatan magang dan kerja, diskon untuk 
                                        kegiatan dan merchandise, serta akses ke database anggota dan sumber daya eksklusif.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <button onclick="toggleFAQ(4)" class="flex items-center justify-between w-full text-left">
                                    <h4 class="text-lg font-bold text-white">Bagaimana cara mendapatkan informasi kegiatan terbaru?</h4>
                                    <span class="material-symbols-outlined text-text-muted transition-transform" id="faq-icon-4">expand_more</span>
                                </button>
                                <div id="faq-content-4" class="hidden mt-4">
                                    <p class="text-text-muted">
                                        Informasi kegiatan terbaru dapat diperoleh melalui: website resmi kami, newsletter email, 
                                        media sosial (Instagram, Facebook, LinkedIn), dan grup WhatsApp resmi untuk anggota. 
                                        Untuk non-anggota, silakan berlangganan newsletter di halaman beranda.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <script>
    // Character counter for message textarea
    const messageTextarea = document.getElementById('pesan');
    const charCount = document.getElementById('charCount');
    
    if (messageTextarea && charCount) {
        messageTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length}/2000 karakter`;
            
            if (length > 2000) {
                charCount.style.color = '#ef4444';
                this.value = this.value.substring(0, 2000);
            } else if (length > 1800) {
                charCount.style.color = '#f59e0b';
            } else {
                charCount.style.color = '#A1A1AA';
            }
        });
        
        // Initialize count
        messageTextarea.dispatchEvent(new Event('input'));
    }
    
    // FAQ toggle function
    function toggleFAQ(id) {
        const content = document.getElementById('faq-content-' + id);
        const icon = document.getElementById('faq-icon-' + id);
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            content.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }
    
    // Form validation
    const contactForm = document.querySelector('form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                input.classList.remove('border-red-500');
                
                if (!input.value.trim()) {
                    input.classList.add('border-red-500');
                    isValid = false;
                }
                
                if (input.type === 'email' && input.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(input.value.trim())) {
                        input.classList.add('border-red-500');
                        isValid = false;
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap periksa kembali form yang Anda isi.');
            }
        });
    }
    </script>
</body>
</html>