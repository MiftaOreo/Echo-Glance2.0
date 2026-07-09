<?php
/**
 * ECHO-GLANCE — Login Page (index.php)
 * Split-screen authentication with role-based redirect
 */

session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'keluarga') {
        header('Location: dashboard-keluarga.php');
        exit;
    } elseif ($_SESSION['role'] === 'tenaga_medis' || $_SESSION['role'] === 'admin') {
        if (isset($_SESSION['status_verifikasi']) && $_SESSION['status_verifikasi'] === 'pending') {
            header('Location: pending.php');
            exit;
        }
        header('Location: dashboard-medis.php');
        exit;
    }
}

require_once 'includes/db.php';

$error = '';
$csrfToken = generateCSRFToken();

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Sesi tidak valid. Silakan coba lagi.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Email dan password harus diisi.';
        } else {
            try {
                $db = getDB();
                $stmt = $db->prepare('SELECT id, nama, email, password, role, status_verifikasi FROM users WHERE email = ?');
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Regenerate session ID for security
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['status_verifikasi'] = $user['status_verifikasi'];

                    // Role-based redirect
                    if ($user['role'] === 'keluarga') {
                        header('Location: dashboard-keluarga.php');
                        exit;
                    } elseif ($user['role'] === 'tenaga_medis') {
                        if ($user['status_verifikasi'] === 'approved') {
                            header('Location: dashboard-medis.php');
                            exit;
                        } else {
                            header('Location: pending.php');
                            exit;
                        }
                    } elseif ($user['role'] === 'admin') {
                        header('Location: dashboard-medis.php');
                        exit;
                    }
                } else {
                    $error = 'Email atau password salah.';
                }
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            }
        }
    }
}

$pageTitle = 'Masuk';
$pageCSS = ['assets/css/auth.css'];
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <!-- Left Panel: Brand Showcase -->
    <div class="auth-brand">
        <div class="floating-shape floating-shape-1"></div>
        <div class="floating-shape floating-shape-2"></div>
        <div class="floating-shape floating-shape-3"></div>

        <div class="auth-brand-content">
            <img src="assets/img/logo_echo_glance.png" alt="ECHO-GLANCE" class="auth-brand-logo">
            <h1>ECHO<span>-GLANCE</span></h1>
            <p>Dual-Layer Eye Blink Messenger — Sistem komunikasi asistif berbasis IoT untuk pasien stroke dan paralisis.</p>

            <div class="auth-features">
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">👁</div>
                    <span class="auth-feature-text">Deteksi kedipan mata real-time</span>
                </div>
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">🧠</div>
                    <span class="auth-feature-text">Monitoring posisi kepala (MPU6050)</span>
                </div>
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">💪</div>
                    <span class="auth-feature-text">Progres terapi otot pipi (FSR402)</span>
                </div>
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">🔔</div>
                    <span class="auth-feature-text">Notifikasi kebutuhan pasien instan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="auth-form-panel">
        <div class="auth-form-container">
            <div class="auth-form-header">
                <img src="assets/img/logo_echo_glance.png" alt="ECHO-GLANCE" class="auth-logo-mobile">
                <h2>Selamat Datang</h2>
                <p>Masuk ke dashboard monitoring ECHO-GLANCE</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" id="loginError">
                    <span>⚠️</span>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="index.php" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="nama@email.com"
                        value="<?php echo isset($_POST['email']) ? e($_POST['email']) : ''; ?>"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                            👁
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" id="btnLogin">
                    Masuk
                </button>
            </form>

            <div class="auth-footer">
                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </div>

            <div class="auth-divider">Demo Akun</div>

            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.8125rem; color: var(--color-text-muted);">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge badge-primary" style="font-size: 0.625rem;">Keluarga</span>
                    <code style="font-size: 0.75rem;">siti.keluarga@gmail.com</code>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge badge-info" style="font-size: 0.625rem;">Medis</span>
                    <code style="font-size: 0.75rem;">dr.ahmad@hospital.id</code>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge badge-warning" style="font-size: 0.625rem;">Admin</span>
                    <code style="font-size: 0.75rem;">admin@echoglance.id</code>
                </div>
                <div style="font-size: 0.75rem; color: var(--color-text-light); margin-top: 4px;">
                    Password semua akun: <code style="font-size: 0.75rem;">password</code>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password toggle
document.getElementById('togglePassword').addEventListener('click', function() {
    const pwd = document.getElementById('password');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
    this.textContent = pwd.type === 'password' ? '👁' : '🙈';
});

// Loading state on submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnLogin');
    btn.classList.add('btn-loading');
    btn.disabled = true;
});
</script>

</body>
</html>
