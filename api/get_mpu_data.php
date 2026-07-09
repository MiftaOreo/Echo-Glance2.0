<?php
/**
 * ECHO-GLANCE API — Get MPU6050 Data
 * Params: ?range=today | ?from=YYYY-MM-DD&to=YYYY-MM-DD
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

    $range = $_GET['range'] ?? '';

    if ($range === 'today') {
        $where[] = 'DATE(timestamp) = CURDATE()';
    } elseif (!empty($_GET['from']) && !empty($_GET['to'])) {
        $where[] = 'DATE(timestamp) >= ?';
        $params[] = $_GET['from'];
        $where[] = 'DATE(timestamp) <= ?';
        $params[] = $_GET['to'];
    }

    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT id, pitch, roll, event_label, timestamp FROM mpu_log $whereClause ORDER BY timestamp ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
