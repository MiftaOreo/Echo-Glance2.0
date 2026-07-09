<?php
/**
 * ECHO-GLANCE — Dashboard Keluarga
 * Real-time family monitoring: device status, blink guide, notifications, history
 */

session_start();
require_once 'includes/db.php';
requireRole(['keluarga']);

$pageTitle = 'Dashboard Keluarga';
$pageCSS = ['assets/css/dashboard.css'];
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="main-content">
    <!-- Header -->
    <div class="dashboard-header animate-fadeInUp">
        <div>
            <h1>Dashboard Keluarga</h1>
            <p class="page-subtitle">Monitoring kebutuhan pasien secara real-time</p>
        </div>
        <div class="header-actions">
            <div class="refresh-indicator">
                <span class="refresh-dot"></span>
                <span>Live — setiap 3 detik</span>
            </div>
            <button class="audio-toggle" id="audioToggleBtn" onclick="EchoGlance.toggleAudio()">
                🔇 Suara Mati
            </button>
        </div>
    </div>

    <!-- Top Grid: Device Status + Notifications -->
    <div class="grid-keluarga-top">
        <!-- Device Status Card -->
        <div class="card device-status-card animate-fadeInUp stagger-1">
            <div class="card-header">
                <h3>
                    <span class="card-icon card-icon-primary">⚡</span>
                    Status Alat
                </h3>
                <span class="label-small" id="deviceLastUpdated">—</span>
            </div>

            <div class="status-device">
                <div class="device-mode-label">Mode Perangkat</div>
                <div class="status-badge-lg tidak-aktif" id="deviceModeBadge">
                    ○ MEMUAT...
                </div>
                <p id="deviceModeDesc" style="font-size:0.75rem;color:var(--color-text-muted);margin-top:6px;margin-bottom:var(--space-md);">
                    Memuat status perangkat...
                </p>

                <div class="sensor-grid">
                    <div class="sensor-item">
                        <span class="sensor-icon">👁</span>
                        <span class="sensor-name">Mata (TCRT5000)</span>
                        <span class="sensor-status ok" id="sensorMata">—</span>
                    </div>
                    <div class="sensor-item">
                        <span class="sensor-icon">🧠</span>
                        <span class="sensor-name">Kepala (MPU6050)</span>
                        <span class="sensor-status ok" id="sensorMPU">—</span>
                    </div>
                    <div class="sensor-item">
                        <span class="sensor-icon">💪</span>
                        <span class="sensor-name">Pipi (FSR402)</span>
                        <span class="sensor-status ok" id="sensorFSR">—</span>
                    </div>
                </div>
            </div>

            <!-- Mode Info -->
            <div style="margin-top:var(--space-md);padding:var(--space-md);background:var(--color-bg);border-radius:var(--radius-md);font-size:0.75rem;color:var(--color-text-muted);">
                <strong style="color:var(--color-text);">💡 Tentang Mode:</strong><br>
                <strong style="color:var(--color-success);">● Aktif</strong> — Semua sensor aktif (saat terapi/kegiatan)<br>
                <strong style="color:#9CA3AF;">○ Tidak Aktif</strong> — Hanya sensor mata (saat pasien tidur/istirahat)
            </div>
        </div>

        <!-- Notification Panel -->
        <div class="card notification-panel animate-fadeInUp stagger-2">
            <div class="card-header">
                <h3>
                    <span class="card-icon card-icon-accent">🔔</span>
                    Notifikasi Real-Time
                </h3>
                <div class="notification-count zero" id="notifCountBadge">0</div>
            </div>

            <div class="notification-list" id="notificationList">
                <div class="empty-state">
                    <div class="empty-icon">⏳</div>
                    <div class="empty-title">Memuat notifikasi...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blink Pattern Guide -->
    <div class="card animate-fadeInUp stagger-3" style="margin-bottom:var(--space-xl);">
        <div class="card-header">
            <h3>
                <span class="card-icon card-icon-primary">👁</span>
                Panduan Pola Kedipan Pasien
            </h3>
        </div>

        <div class="grid-2col gap-lg">
            <!-- Layer 1 -->
            <div style="padding:var(--space-md);border-radius:var(--radius-md);background:var(--color-primary-surface);border:1px solid rgba(37,65,178,0.15);">
                <div class="label-small" style="color:var(--color-primary);margin-bottom:var(--space-sm);">Lapisan 1 — Respon Cepat</div>
                <div style="display:flex;flex-direction:column;gap:var(--space-sm);">
                    <div style="display:flex;align-items:center;gap:var(--space-sm);font-size:0.8125rem;">
                        <span style="font-size:1.25rem;">✅</span>
                        <div>
                            <strong style="color:var(--color-text);">YA</strong>
                            <div style="color:var(--color-text-muted);font-size:0.75rem;">Kedip 1×, tutup mata ±2 detik</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:var(--space-sm);font-size:0.8125rem;">
                        <span style="font-size:1.25rem;">❌</span>
                        <div>
                            <strong style="color:var(--color-text);">TIDAK</strong>
                            <div style="color:var(--color-text-muted);font-size:0.75rem;">Kedip 2× cepat, interval ≤1 detik</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Layer 2 -->
            <div style="padding:var(--space-md);border-radius:var(--radius-md);background:var(--color-accent-surface);border:1px solid rgba(242,114,30,0.15);">
                <div class="label-small" style="color:var(--color-accent);margin-bottom:var(--space-sm);">Lapisan 2 — Menu Kebutuhan</div>
                <div style="font-size:0.75rem;color:var(--color-text-muted);margin-bottom:var(--space-sm);">
                    <strong style="color:var(--color-text);">Buka menu:</strong> Kedip panjang ganda (2× tutup 1.5 detik, jeda 0.5 detik)
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:4px;">
                    <?php
                    $menuItems = [
                        '🚽 Buang air kecil', '🚽 Buang air besar', '🍽️ Makan', '💧 Minum',
                        '😴 Tidur', '🩹 Ganti popok', '📺 Nonton TV', '🔴 Sakit/nyeri', '🔄 Ubah posisi'
                    ];
                    foreach ($menuItems as $item):
                    ?>
                        <span style="font-size:0.6875rem;padding:3px 8px;border-radius:var(--radius-full);background:rgba(242,114,30,0.08);color:var(--color-text);white-space:nowrap;"><?php echo $item; ?></span>
                    <?php endforeach; ?>
                </div>
                <div style="font-size:0.6875rem;color:var(--color-text-light);margin-top:var(--space-xs);">
                    DFPlayer membacakan pilihan → pasien kedip YA/TIDAK
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="card history-section animate-fadeInUp stagger-4" id="histori">
        <div class="card-header">
            <h3>
                <span class="card-icon card-icon-primary">📋</span>
                Histori Kebutuhan Hari Ini
            </h3>
        </div>

        <div class="table-wrapper">
            <table class="table" id="keluargaHistoryTable">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kebutuhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="keluargaHistoryBody">
                    <tr><td colspan="4" class="text-center text-muted" style="padding:2rem;">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        <div class="pagination" id="keluargaHistoryPagination"></div>
    </div>
</main>

<!-- Scripts -->
<script src="assets/js/realtime.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    EchoGlance.init({ pollingInterval: 3000 });
    EchoGlance.requestNotifPermission();

    loadAllData();
    EchoGlance.startPolling([loadAllData], 3000);

    function loadAllData() {
        EchoGlance.fetchDeviceStatus();
        EchoGlance.fetchNotifications({
            today: true,
            limit: 20,
            renderTarget: 'notificationList',
            showAction: true
        });
    }

    loadHistory(1);
    setInterval(() => loadHistory(window._currentHistoryPage || 1), 10000);
});

function loadHistory(page) {
    window._currentHistoryPage = page;
    EchoGlance.fetchKeluargaHistory({
        page: page,
        limit: 10,
        renderTarget: 'keluargaHistoryBody',
        paginationTarget: 'keluargaHistoryPagination',
        onPageChange: 'loadHistory'
    });
}
</script>

<?php include 'includes/footer.php'; ?>
