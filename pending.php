<?php
/**
 * ECHO-GLANCE — Pending Verification Page
 * Shown to Tenaga Medis accounts awaiting admin approval
 */

session_start();
require_once 'includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// If already approved, redirect to dashboard
if (isset($_SESSION['status_verifikasi']) && $_SESSION['status_verifikasi'] === 'approved') {
    if ($_SESSION['role'] === 'keluarga') {
        header('Location: dashboard-keluarga.php');
    } else {
        header('Location: dashboard-medis.php');
    }
    exit;
}

$pageTitle = 'Menunggu Verifikasi';
$pageCSS = ['assets/css/auth.css'];
include 'includes/header.php';
?>

<div class="pending-wrapper">
    <div class="pending-card">
        <div class="pending-icon">⏳</div>
        <h2>Menunggu Verifikasi</h2>
        <p>
            Akun Anda sedang dalam proses verifikasi oleh admin.
            Kami akan memproses Nomor STR Anda dan menghubungi Anda segera setelah verifikasi selesai.
        </p>

        <div class="alert alert-info" style="text-align: left; margin-bottom: var(--space-xl);">
            <span>ℹ️</span>
            <span>Status saat ini: <strong>Menunggu Persetujuan</strong></span>
        </div>

        <div id="statusResult" class="hidden" style="margin-bottom: var(--space-lg);"></div>

        <div class="pending-actions">
            <button class="btn btn-primary" id="btnCheckStatus" onclick="checkStatus()">
                🔄 Cek Status
            </button>
            <a href="logout.php" class="btn btn-outline">
                🚪 Logout
            </a>
        </div>
    </div>

    <p style="margin-top: var(--space-xl); color: var(--color-text-light); font-size: 0.8125rem;">
        © 2026 ECHO-GLANCE — KMIPN 2026
    </p>
</div>

<script>
function checkStatus() {
    const btn = document.getElementById('btnCheckStatus');
    const result = document.getElementById('statusResult');

    btn.classList.add('btn-loading');
    btn.disabled = true;

    fetch('api/check_status.php')
        .then(res => res.json())
        .then(data => {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
            result.classList.remove('hidden');

            if (data.status === 'approved') {
                result.innerHTML = '<div class="alert alert-success"><span>✅</span><span>Akun Anda telah disetujui! Mengalihkan ke dashboard...</span></div>';
                setTimeout(() => {
                    window.location.href = 'dashboard-medis.php';
                }, 2000);
            } else if (data.status === 'rejected') {
                result.innerHTML = '<div class="alert alert-danger"><span>❌</span><span>Maaf, akun Anda ditolak. Hubungi admin untuk informasi lebih lanjut.</span></div>';
            } else {
                result.innerHTML = '<div class="alert alert-warning"><span>⏳</span><span>Status masih menunggu. Silakan cek kembali nanti.</span></div>';
            }
        })
        .catch(() => {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
            result.classList.remove('hidden');
            result.innerHTML = '<div class="alert alert-danger"><span>⚠️</span><span>Gagal memeriksa status. Coba lagi.</span></div>';
        });
}
</script>

</body>
</html>
