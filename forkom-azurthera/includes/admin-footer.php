<?php
$settings = getSettings($pdo);
?>
</div> <!-- Close main container -->

<footer class="mt-16 border-t border-white/10 bg-black/50">
    <div class="max-w-full mx-auto px-4 md:px-8 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="size-8 rounded bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[18px]">admin_panel_settings</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-white">Admin Panel</p>
                    <p class="text-xs text-gray-500"><?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?></p>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-6 text-sm text-gray-500">
                    <span>Status: <span class="font-medium text-green-400">Online</span></span>
                    <span>Pengguna: <span class="font-medium text-white"><?php echo $_SESSION['admin_nama']; ?></span></span>
                    <span>Role: <span class="font-medium text-white"><?php echo ucfirst($_SESSION['admin_role']); ?></span></span>
                </div>
                
                <div class="text-xs text-gray-600">
                    © <?php echo date('Y'); ?> <?php echo $settings['nama_organisasi'] ?? 'Forkom Pemandu'; ?>
                    <span class="hidden sm:inline"> • Hak Cipta Dilindungi</span>
                </div>
            </div>
        </div>
        
        <!-- System info -->
        <div class="mt-4 pt-4 border-t border-white/5">
            <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600">
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">memory</span>
                    <span>PHP <?php echo phpversion(); ?></span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">database</span>
                    <span>MySQL</span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                    <span><?php echo date('d M Y H:i:s'); ?></span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">speed</span>
                    <span>Load time: <?php echo round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 3); ?>s</span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">storage</span>
                    <span>Mem: <?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- System alerts -->
<div id="system-alerts" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

<script>
// System status monitoring
function updateSystemStatus() {
    fetch('../includes/system-status.php')
        .then(response => response.json())
        .then(data => {
            if (data.maintenance_mode) {
                showAlert('Sistem dalam mode maintenance', 'warning');
            }
            
            if (data.db_status === 'error') {
                showAlert('Koneksi database bermasalah', 'error');
            }
            
            // Update memory usage
            const memElement = document.querySelector('[data-memory]');
            if (memElement) {
                memElement.textContent = 'Mem: ' + data.memory_usage.toFixed(2) + ' MB';
            }
        })
        .catch(error => console.error('Error checking system status:', error));
}

// Show alert
function showAlert(message, type = 'info') {
    const alertsContainer = document.getElementById('system-alerts');
    if (!alertsContainer) return;
    
    const alertId = 'alert-' + Date.now();
    const colors = {
        info: 'bg-blue-500/20 border-blue-500/30 text-blue-400',
        success: 'bg-green-500/20 border-green-500/30 text-green-400',
        warning: 'bg-amber-500/20 border-amber-500/30 text-amber-400',
        error: 'bg-red-500/20 border-red-500/30 text-red-400'
    };
    
    const alertHTML = `
        <div id="${alertId}" class="flex items-center gap-3 px-4 py-3 rounded-lg border backdrop-blur-sm ${colors[type]} animate-slide-up">
            <span class="material-symbols-outlined text-[20px]">
                ${type === 'info' ? 'info' : type === 'success' ? 'check_circle' : type === 'warning' ? 'warning' : 'error'}
            </span>
            <span class="text-sm font-medium">${message}</span>
            <button onclick="document.getElementById('${alertId}').remove()" class="ml-4 p-1 hover:opacity-70">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
    `;
    
    alertsContainer.insertAdjacentHTML('afterbegin', alertHTML);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }
    }, 5000);
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl + D: Go to dashboard
    if (e.ctrlKey && e.key === 'd') {
        e.preventDefault();
        window.location.href = 'dashboard.php';
    }
    
    // Ctrl + P: Go to profile
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        window.location.href = 'profile.php';
    }
    
    // Ctrl + L: Go to logs
    if (e.ctrlKey && e.key === 'l') {
        e.preventDefault();
        window.location.href = 'logs.php';
    }
    
    // Ctrl + Q: Logout
    if (e.ctrlKey && e.key === 'q') {
        e.preventDefault();
        if (confirm('Yakin ingin logout?')) {
            window.location.href = '../logout.php';
        }
    }
});

// Auto update system status every 30 seconds
setInterval(updateSystemStatus, 30000);

// Initial update
updateSystemStatus();
</script>

<style>
@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slide-up 0.3s ease-out;
}

/* Custom scrollbar for admin */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>
</body>
</html>