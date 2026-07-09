<?php
/**
 * ECHO-GLANCE API — Check Account Verification Status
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
    $stmt = $db->prepare('SELECT status_verifikasi FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        // Update session
        $_SESSION['status_verifikasi'] = $user['status_verifikasi'];

        echo json_encode([
            'success' => true,
            'status' => $user['status_verifikasi']
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
