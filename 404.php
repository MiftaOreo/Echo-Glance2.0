<?php
/**
 * ECHO-GLANCE — 404 Not Found
 */
session_start();
$pageTitle = 'Halaman Tidak Ditemukan';
$pageCSS = ['assets/css/auth.css'];
require_once 'includes/db.php';
include 'includes/header.php';

$redirectUrl = 'index.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'keluarga') $redirectUrl = 'dashboard-keluarga.php';
    elseif ($_SESSION['role'] === 'tenaga_medis' || $_SESSION['role'] === 'admin') $redirectUrl = 'dashboard-medis.php';
}
?>

<div class="pending-wrapper">
    <div class="pending-card">
        <div class="pending-icon" style="background:var(--color-primary-surface);color:var(--color-primary);">🔍</div>
        <h2>404 — Halaman Tidak Ditemukan</h2>
        <p>Halaman yang Anda cari tidak ditemukan atau telah dipindahkan. Silakan kembali ke dashboard.</p>
        <a href="<?php echo e($redirectUrl); ?>" class="btn btn-primary btn-lg">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
