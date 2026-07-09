<?php
/**
 * ECHO-GLANCE — Register Page
 * User registration with role selection (Keluarga / Tenaga Medis)
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'includes/db.php';

$error = '';
$success = '';
$csrfToken = generateCSRFToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Sesi tidak valid. Silakan coba lagi.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'keluarga';
        $strNumber = trim($_POST['str_number'] ?? '');

        // Validation
        if (empty($nama) || empty($email) || empty($password) || empty($confirmPassword)) {
            $error = 'Semua field wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Konfirmasi password tidak cocok.';
        } elseif (!in_array($role, ['keluarga', 'tenaga_medis'])) {
            $error = 'Peran tidak valid.';
        } elseif ($role === 'tenaga_medis' && empty($strNumber)) {
            $error = 'Nomor STR wajib diisi untuk Tenaga Medis.';
        } else {
            try {
                $db = getDB();

                // Check if email already exists
                $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $statusVerifikasi = ($role === 'keluarga') ? 'approved' : 'pending';
                    $strValue = ($role === 'tenaga_medis') ? $strNumber : null;

                    $stmt = $db->prepare('INSERT INTO users (nama, email, password, role, status_verifikasi, str_number) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$nama, $email, $hashedPassword, $role, $statusVerifikasi, $strValue]);

                    if ($role === 'keluarga') {
                        $success = 'keluarga';
                    } else {
                        $success = 'tenaga_medis';
                    }
                }
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            }
        }
    }
}

$pageTitle = 'Daftar Akun';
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
            <p>Bergabunglah dengan platform monitoring ECHO-GLANCE untuk memantau kebutuhan pasien secara real-time.</p>

            <div class="auth-features">
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">👨‍👩‍👦</div>
                    <span class="auth-feature-text">Keluarga: Pantau kebutuhan pasien 24/7</span>
                </div>
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">🩺</div>
                    <span class="auth-feature-text">Tenaga Medis: Analisis grafik terapi</span>
                </div>
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">🔒</div>
                    <span class="auth-feature-text">Data aman dengan autentikasi terverifikasi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Register Form -->
    <div class="auth-form-panel">
        <div class="auth-form-container">
            <?php if ($success): ?>
                <!-- Success State -->
                <div class="auth-success animate-fadeInUp">
                    <div class="success-icon">✓</div>
                    <?php if ($success === 'keluarga'): ?>
                        <h3>Akun Berhasil Dibuat!</h3>
                        <p>Anda dapat langsung masuk ke dashboard monitoring.</p>
                        <a href="index.php" class="btn btn-primary btn-lg">Masuk Sekarang</a>
                    <?php else: ?>
                        <h3>Pendaftaran Berhasil!</h3>
                        <p>Akun Anda sedang menunggu verifikasi admin. Anda akan dihubungi setelah Nomor STR diverifikasi.</p>
                        <a href="index.php" class="btn btn-primary btn-lg">Kembali ke Login</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Register Form -->
                <div class="auth-form-header">
                    <img src="assets/img/logo_echo_glance.png" alt="ECHO-GLANCE" class="auth-logo-mobile">
                    <h2>Buat Akun Baru</h2>
                    <p>Daftar untuk mengakses dashboard monitoring</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <span>⚠️</span>
                        <span><?php echo e($error); ?></span>
                    </div>
                <?php endif; ?>

                <form class="auth-form" method="POST" action="register.php" id="registerForm">
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-input"
                            placeholder="Masukkan nama lengkap"
                            value="<?php echo isset($_POST['nama']) ? e($_POST['nama']) : ''; ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="reg-email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="reg-email"
                            name="email"
                            class="form-input"
                            placeholder="nama@email.com"
                            value="<?php echo isset($_POST['email']) ? e($_POST['email']) : ''; ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pilih Peran</label>
                        <div class="role-selector">
                            <div class="role-option">
                                <input type="radio" id="roleKeluarga" name="role" value="keluarga" <?php echo (!isset($_POST['role']) || $_POST['role'] === 'keluarga') ? 'checked' : ''; ?>>
                                <label for="roleKeluarga">
                                    <span class="role-icon">👨‍👩‍👦</span>
                                    <span class="role-name">Keluarga</span>
                                    <span class="role-desc">Pantau kebutuhan pasien</span>
                                </label>
                            </div>
                            <div class="role-option">
                                <input type="radio" id="roleMedis" name="role" value="tenaga_medis" <?php echo (isset($_POST['role']) && $_POST['role'] === 'tenaga_medis') ? 'checked' : ''; ?>>
                                <label for="roleMedis">
                                    <span class="role-icon">🩺</span>
                                    <span class="role-name">Tenaga Medis</span>
                                    <span class="role-desc">Analisis & terapi</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- STR Field (conditional) -->
                    <div class="str-field form-group" id="strFieldContainer">
                        <label for="str_number" class="form-label">Nomor STR</label>
                        <input
                            type="text"
                            id="str_number"
                            name="str_number"
                            class="form-input"
                            placeholder="Contoh: STR-2024-001234"
                            value="<?php echo isset($_POST['str_number']) ? e($_POST['str_number']) : ''; ?>"
                        >
                        <span class="form-hint">Nomor Surat Tanda Registrasi akan diverifikasi oleh admin.</span>
                    </div>

                    <div class="form-group">
                        <label for="reg-password" class="form-label">Password</label>
                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="reg-password"
                                name="password"
                                class="form-input"
                                placeholder="Minimal 6 karakter"
                                required
                                minlength="6"
                            >
                            <button type="button" class="password-toggle" id="toggleRegPassword" aria-label="Toggle password">👁</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                class="form-input"
                                placeholder="Ketik ulang password"
                                required
                            >
                        </div>
                        <div class="form-error hidden" id="passwordMatchError">⚠ Password tidak cocok</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" id="btnRegister">
                        Daftar
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Sudah punya akun? <a href="index.php">Masuk di sini</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="assets/js/auth.js"></script>

</body>
</html>
