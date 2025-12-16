<?php
http_response_code(404);
require_once 'includes/config.php';
require_once 'includes/functions.php';
$settings = getSettings($pdo);
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Halaman Tidak Ditemukan - Forkom Pemandu</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0ea5e9",
                        "background-dark": "#020617",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"],
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-dark min-h-screen flex items-center justify-center p-4 font-display">
    <div class="text-center">
        <div class="mb-8">
            <span class="text-9xl font-bold text-white opacity-10">404</span>
        </div>
        <h1 class="text-4xl font-bold text-white mb-4">Halaman Tidak Ditemukan</h1>
        <p class="text-gray-400 mb-8 max-w-md mx-auto">
            Halaman yang Anda cari tidak ditemukan atau telah dipindahkan.
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="index.php" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                Kembali ke Beranda
            </a>
            <a href="javascript:history.back()" class="px-6 py-3 border border-white/20 hover:bg-white/5 text-white font-semibold rounded-lg transition-colors">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>