<?php
/**
 * ECHO-GLANCE — Header Include
 * HTML <head> section with meta tags, CSS, and session init
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ECHO-GLANCE — Dual-Layer Eye Blink Messenger IoT Dashboard untuk pasien stroke dan paralisis. Monitoring real-time kebutuhan pasien.">
    <meta name="author" content="ECHO-GLANCE Team — KMIPN 2026">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' — ECHO-GLANCE' : 'ECHO-GLANCE — IoT Dashboard'; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/logo_echo_glance.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (isset($pageCSS)): ?>
        <?php foreach ($pageCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo e($css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CSRF Token for JS -->
    <meta name="csrf-token" content="<?php echo e($csrfToken); ?>">
</head>
<body>
