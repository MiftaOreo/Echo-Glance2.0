<?php
/**
 * ECHO-GLANCE API — Get Device Status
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
    $stmt = $db->query('SELECT * FROM device_status WHERE id = 1');
    $status = $stmt->fetch();

    if ($status) {
        echo json_encode([
            'success' => true,
            'data' => [
                'mode' => $status['mode'],
                'sensors' => [
                    'mata' => (bool)$status['sensor_mata'],
                    'mpu' => (bool)$status['sensor_mpu'],
                    'fsr' => (bool)$status['sensor_fsr']
                ],
                'last_updated' => $status['last_updated']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => [
                'mode' => 'tidak_aktif',
                'sensors' => ['mata' => false, 'mpu' => false, 'fsr' => false],
                'last_updated' => null
            ]
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
