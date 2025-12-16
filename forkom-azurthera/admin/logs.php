<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

// Only superadmin can view logs
if ($_SESSION['admin_role'] != 'superadmin') {
    $_SESSION['error'] = 'Akses ditolak! Hanya superadmin yang dapat melihat log.';
    header('Location: dashboard.php');
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Search filter
$search = $_GET['search'] ?? '';
$admin_id = $_GET['admin'] ?? '';

// Build query
$sql = "SELECT l.*, a.nama_lengkap as admin_nama FROM logs l LEFT JOIN admin a ON l.admin_id = a.id WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (l.aksi LIKE ? OR l.keterangan LIKE ? OR l.ip_address LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($admin_id) {
    $sql .= " AND l.admin_id = ?";
    $params[] = $admin_id;
}

$sql .= " ORDER BY l.dibuat_pada DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;

// Get logs
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Get total for pagination
$count_sql = "SELECT COUNT(*) as total FROM logs l WHERE 1=1";
$count_params = [];

if ($search) {
    $count_sql .= " AND (l.aksi LIKE ? OR l.keterangan LIKE ? OR l.ip_address LIKE ?)";
    $count_params[] = "%$search%";
    $count_params[] = "%$search%";
    $count_params[] = "%$search%";
}

if ($admin_id) {
    $count_sql .= " AND l.admin_id = ?";
    $count_params[] = $admin_id;
}

$stmt = $pdo->prepare($count_sql);
$stmt->execute($count_params);
$total = $stmt->fetch()['total'];
$total_pages = ceil($total / $per_page);

// Get admins for filter
$admins = $pdo->query("SELECT id, nama_lengkap FROM admin ORDER BY nama_lengkap")->fetchAll();
?>
<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Log Aktivitas - Admin Forkom Pemandu</title>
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
                        "dark-bg": "#0f172a",
                        "dark-surface": "#1e293b",
                        "dark-surface-hover": "#334155",
                        "text-main": "#ffffff",
                        "text-muted": "#94a3b8",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-dark-bg text-text-muted font-display min-h-screen">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-full">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Log Aktivitas Sistem</h1>
                    <p class="text-gray-400">Rekam aktivitas administrator dalam sistem</p>
                </div>

                <!-- Filter -->
                <div class="bg-dark-surface rounded-xl border border-white/10 p-6 mb-8">
                    <form method="GET" action="" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Cari</label>
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                       placeholder="Cari aksi, keterangan, atau IP..."
                                       class="w-full px-4 py-2.5 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Admin</label>
                                <select name="admin" class="w-full px-4 py-2.5 bg-black/30 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Semua Admin</option>
                                    <?php foreach($admins as $admin): ?>
                                    <option value="<?php echo $admin['id']; ?>" <?php echo $admin_id == $admin['id'] ? 'selected' : ''; ?>>
                                        <?php echo $admin['nama_lengkap']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="flex items-end">
                                <button type="submit" class="w-full px-4 py-2.5 bg-primary hover:bg-primary/90 text-white font-medium rounded-lg transition-colors">
                                    Filter
                                </button>
                                <?php if($search || $admin_id): ?>
                                <a href="logs.php" class="ml-2 px-4 py-2.5 border border-white/20 hover:bg-white/5 text-white font-medium rounded-lg transition-colors">
                                    Reset
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Logs Table -->
                <div class="bg-dark-surface rounded-xl border border-white/10 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-black/30 border-b border-white/10">
                                <tr>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Waktu</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Admin</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">Keterangan</th>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-gray-300">IP Address</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php if(count($logs) > 0): ?>
                                    <?php foreach($logs as $log): ?>
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="py-4 px-6">
                                            <div>
                                                <p class="text-sm font-medium text-white"><?php echo date('d/m/Y', strtotime($log['dibuat_pada'])); ?></p>
                                                <p class="text-xs text-gray-400"><?php echo date('H:i:s', strtotime($log['dibuat_pada'])); ?></p>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <div class="size-8 rounded-full bg-primary/10 flex items-center justify-center">
                                                    <span class="material-symbols-outlined text-primary text-sm">person</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-white"><?php echo $log['admin_nama'] ?? 'System'; ?></p>
                                                    <p class="text-xs text-gray-400">ID: <?php echo $log['admin_id'] ?: 'System'; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium 
                                                <?php 
                                                if (strpos($log['aksi'], 'login') !== false) echo 'bg-green-500/10 text-green-400';
                                                elseif (strpos($log['aksi'], 'add') !== false) echo 'bg-blue-500/10 text-blue-400';
                                                elseif (strpos($log['aksi'], 'edit') !== false) echo 'bg-amber-500/10 text-amber-400';
                                                elseif (strpos($log['aksi'], 'delete') !== false) echo 'bg-red-500/10 text-red-400';
                                                else echo 'bg-gray-500/10 text-gray-400';
                                                ?>">
                                                <?php echo ucfirst($log['aksi']); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="text-sm text-gray-300"><?php echo $log['keterangan']; ?></p>
                                        </td>
                                        <td class="py-4 px-6">
                                            <code class="text-xs text-gray-400"><?php echo $log['ip_address']; ?></code>
                                            <?php if($log['user_agent']): ?>
                                            <p class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="<?php echo htmlspecialchars($log['user_agent']); ?>">
                                                <?php 
                                                $ua = $log['user_agent'];
                                                if (strpos($ua, 'Windows') !== false) echo 'Windows';
                                                elseif (strpos($ua, 'Mac') !== false) echo 'Mac';
                                                elseif (strpos($ua, 'Linux') !== false) echo 'Linux';
                                                elseif (strpos($ua, 'Android') !== false) echo 'Android';
                                                elseif (strpos($ua, 'iPhone') !== false) echo 'iPhone';
                                                else echo 'Unknown';
                                                ?>
                                            </p>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="5" class="py-8 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-gray-600 mb-2">history</span>
                                            <p class="text-gray-400">Tidak ada log aktivitas</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if(count($logs) > 0): ?>
                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-white/10">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                            <p class="text-sm text-gray-400">
                                Menampilkan <span class="font-semibold text-white"><?php echo min($per_page, count($logs)); ?></span> dari 
                                <span class="font-semibold text-white"><?php echo $total; ?></span> log
                            </p>
                            
                            <?php if($total_pages > 1): ?>
                            <nav class="flex items-center gap-2">
                                <?php if($page > 1): ?>
                                <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&admin=<?php echo $admin_id; ?>" 
                                   class="w-8 h-8 flex items-center justify-center rounded text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                                </a>
                                <?php endif; ?>
                                
                                <?php for($i = 1; $i <= min(5, $total_pages); $i++): ?>
                                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&admin=<?php echo $admin_id; ?>"
                                   class="w-8 h-8 flex items-center justify-center rounded text-sm font-medium transition-colors 
                                          <?php echo $i == $page ? 'bg-primary text-white' : 'text-gray-400 hover:text-white hover:bg-white/5'; ?>">
                                    <?php echo $i; ?>
                                </a>
                                <?php endfor; ?>
                                
                                <?php if($total_pages > 5): ?>
                                <span class="w-8 h-8 flex items-center justify-center text-gray-600 text-sm">...</span>
                                <a href="?page=<?php echo $total_pages; ?>&search=<?php echo urlencode($search); ?>&admin=<?php echo $admin_id; ?>"
                                   class="w-8 h-8 flex items-center justify-center rounded text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5">
                                    <?php echo $total_pages; ?>
                                </a>
                                <?php endif; ?>
                                
                                <?php if($page < $total_pages): ?>
                                <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&admin=<?php echo $admin_id; ?>"
                                   class="w-8 h-8 flex items-center justify-center rounded text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                                </a>
                                <?php endif; ?>
                            </nav>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Log otomatis dibersihkan setelah 30 hari</p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="if(confirm('Yakin ingin menghapus semua log?')) location.href='logs-clear.php'"
                                class="px-4 py-2 border border-red-500/20 text-red-400 hover:bg-red-500/10 rounded-lg text-sm font-medium transition-colors">
                            Hapus Semua Log
                        </button>
                        <a href="logs-export.php" class="px-4 py-2 bg-primary/10 border border-primary/20 text-primary hover:bg-primary/20 rounded-lg text-sm font-medium transition-colors">
                            Export CSV
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>