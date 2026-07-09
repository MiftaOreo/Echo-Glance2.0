<?php
/**
 * ECHO-GLANCE — 403 Forbidden
 */
session_start();
$pageTitle = 'Akses Ditolak';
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
        <div class="pending-icon" style="background:var(--color-danger-surface);color:var(--color-danger);">🚫</div>
        <h2>403 — Akses Ditolak</h2>
        <p>Anda tidak memiliki izin untuk mengakses halaman ini. Pastikan Anda memiliki role yang sesuai.</p>
        <a href="<?php echo e($redirectUrl); ?>" class="btn btn-primary btn-lg">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
