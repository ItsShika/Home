<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        $_SESSION['admin_role'] = $admin['role'];
        
        // Update last login
        $pdo->prepare("UPDATE admin SET terakhir_login = NOW() WHERE id = ?")->execute([$admin['id']]);
        
        // Add log
        addLog($pdo, $admin['id'], 'login', 'Login ke sistem');
        
        header('Location: admin/dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: admin/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login Admin - Forkom Pemandu</title>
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
                        "primary": "#0ea5e9",
                        "background-dark": "#020617",
                        "surface-dark": "#0f172a",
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
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="inline-flex size-16 items-center justify-center rounded-xl bg-primary text-white shadow-glow mb-4">
                <span class="material-symbols-outlined text-[32px]">admin_panel_settings</span>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Admin Login</h1>
            <p class="text-gray-400">Masuk ke dashboard administrasi</p>
        </div>
        
        <div class="bg-surface-dark rounded-xl border border-white/10 p-8 shadow-2xl">
            <?php if($error): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                <p class="text-red-400 text-sm"><?php echo $error; ?></p>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                <span class="material-symbols-outlined">person</span>
                            </span>
                            <input type="text" name="username" required 
                                   class="w-full pl-10 pr-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Masukkan username">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                <span class="material-symbols-outlined">lock</span>
                            </span>
                            <input type="password" name="password" required 
                                   class="w-full pl-10 pr-4 py-3 bg-black/30 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Masukkan password">
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" 
                                class="w-full py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background-dark">
                            Masuk
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="mt-8 pt-6 border-t border-white/10">
                <p class="text-center text-sm text-gray-500">
                    Kembali ke <a href="index.php" class="text-primary hover:text-primary/80">Beranda</a>
                </p>
            </div>
        </div>
        
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-600">© <?php echo date('Y'); ?> Forkom Pemandu</p>
        </div>
    </div>
</body>
</html>