<?php
/**
 * ECHO-GLANCE API — Get FSR402 Data
 * Params: ?from=YYYY-MM-DD&to=YYYY-MM-DD
 */
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $db = getDB();
    $where = [];
    $params = [];

    if (!empty($_GET['from'])) {
        $where[] = 'tanggal >= ?';
        $params[] = $_GET['from'];
    }
    if (!empty($_GET['to'])) {
        $where[] = 'tanggal <= ?';
        $params[] = $_GET['to'];
    }

    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT * FROM fsr_log $whereClause ORDER BY tanggal ASC, FIELD(sesi_label, 'Pagi', 'Siang', 'Sore')";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();

    // Calculate baseline (earliest session average)
    $baselineStmt = $db->query('SELECT AVG(gaya_rata_rata) as baseline FROM fsr_log WHERE tanggal = (SELECT MIN(tanggal) FROM fsr_log)');
    $baseline = $baselineStmt->fetch()['baseline'] ?? 0;

    // Today's stats
    $todayStmt = $db->query("SELECT 
        AVG(gaya_rata_rata) as avg_force,
        AVG(jumlah_gerakan) as avg_movements,
        AVG(standar_deviasi) as avg_std_dev
        FROM fsr_log WHERE tanggal = CURDATE()");
    $todayStats = $todayStmt->fetch();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'baseline' => round((float)$baseline, 1),
        'today_stats' => [
            'avg_force' => round((float)($todayStats['avg_force'] ?? 0), 1),
            'avg_movements' => round((float)($todayStats['avg_movements'] ?? 0), 1),
            'avg_std_dev' => round((float)($todayStats['avg_std_dev'] ?? 0), 1)
        ],
        'count' => count($data)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
