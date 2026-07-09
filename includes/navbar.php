<?php
/**
 * ECHO-GLANCE — Sidebar Navigation
 * Responsive sidebar with branding, navigation links, and user info
 */

$currentPage = basename($_SERVER['PHP_SELF']);
$userName = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'User';
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$userInitials = '';
$nameParts = explode(' ', $userName);
foreach ($nameParts as $part) {
    $userInitials .= mb_strtoupper(mb_substr($part, 0, 1));
    if (strlen($userInitials) >= 2) break;
}

// Role display text
$roleLabels = [
    'keluarga' => 'Keluarga Pasien',
    'tenaga_medis' => 'Tenaga Medis',
    'admin' => 'Administrator'
];
$roleDisplay = isset($roleLabels[$userRole]) ? $roleLabels[$userRole] : $userRole;
?>

<!-- Mobile Menu Toggle -->
<button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
    ☰
</button>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="assets/img/logo_echo_glance.png" alt="ECHO-GLANCE Logo">
        <div>
            <div class="brand-name">ECHO-GLANCE</div>
            <div class="brand-tagline">IoT Dashboard</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        <?php if ($userRole === 'keluarga'): ?>
            <a href="dashboard-keluarga.php" class="nav-item <?php echo $currentPage === 'dashboard-keluarga.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
        <?php endif; ?>

        <?php if ($userRole === 'tenaga_medis' || $userRole === 'admin'): ?>
            <a href="dashboard-medis.php" class="nav-item <?php echo $currentPage === 'dashboard-medis.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
        <?php endif; ?>

        <div class="nav-section-label" style="margin-top: var(--space-md);">Monitoring</div>

        <?php if ($userRole === 'keluarga'): ?>
            <a href="#notifikasi" class="nav-item" id="navNotifikasi">
                <span class="nav-icon">🔔</span>
                <span>Notifikasi</span>
            </a>
            <a href="#histori" class="nav-item" id="navHistori">
                <span class="nav-icon">📋</span>
                <span>Histori Hari Ini</span>
            </a>
        <?php endif; ?>

        <?php if ($userRole === 'tenaga_medis' || $userRole === 'admin'): ?>
            <a href="#grafik-mpu" class="nav-item" id="navGrafikMPU">
                <span class="nav-icon">🧠</span>
                <span>Grafik MPU6050</span>
            </a>
            <a href="#grafik-fsr" class="nav-item" id="navGrafikFSR">
                <span class="nav-icon">💪</span>
                <span>Grafik FSR402</span>
            </a>
            <a href="#histori-command" class="nav-item" id="navHistoriCmd">
                <span class="nav-icon">📋</span>
                <span>Histori Command</span>
            </a>
        <?php endif; ?>

        <?php if ($userRole === 'admin'): ?>
            <div class="nav-section-label" style="margin-top: var(--space-md);">Administrasi</div>
            <a href="#admin-panel" class="nav-item" id="navAdmin">
                <span class="nav-icon">⚙️</span>
                <span>Kelola Akun</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar"><?php echo e($userInitials); ?></div>
            <div class="user-info">
                <div class="user-name"><?php echo e($userName); ?></div>
                <div class="user-role"><?php echo e($roleDisplay); ?></div>
            </div>
        </div>
        <a href="logout.php" class="nav-item" style="margin-top: var(--space-sm); color: rgba(255,255,255,0.5);">
            <span class="nav-icon">🚪</span>
            <span>Logout</span>
        </a>
    </div>
</aside>

<script>
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('mobileOverlay');

    if (toggle) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    // Handle sidebar hash links for tab switching & smooth scrolling
    document.querySelectorAll('a.nav-item[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            
            // Remove active class from all hash nav items, and add to current
            document.querySelectorAll('a.nav-item[href^="#"]').forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            // Map target IDs to their respective tab names
            let tabName = null;
            if (targetId === 'grafik-mpu' || targetId === 'grafik-fsr') tabName = 'grafik';
            else if (targetId === 'histori-command' || targetId === 'histori') tabName = 'histori';
            else if (targetId === 'admin-panel') tabName = 'admin';
            else if (targetId === 'notifikasi') tabName = 'overview';
            
            // Call switchTab if it exists in the page
            if (tabName && typeof switchTab === 'function') {
                switchTab(tabName);
                
                // Scroll to the specific section after a short delay for rendering
                setTimeout(() => {
                    const el = document.getElementById(targetId);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 100);
            }
            
            // Close mobile sidebar if open
            if (sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            }
        });
    });
});
</script>
