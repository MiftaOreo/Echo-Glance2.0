<?php
/**
 * ECHO-GLANCE API — Admin Action (Approve/Reject Tenaga Medis)
 * POST: { action: 'approve'|'reject', user_id: int }
 */
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Admin only
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$userId = (int)($input['user_id'] ?? 0);

if (!in_array($action, ['approve', 'reject']) || $userId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid parameters']);
    exit;
}

try {
    $db = getDB();

    $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
    $stmt = $db->prepare('UPDATE users SET status_verifikasi = ? WHERE id = ? AND role = ? AND status_verifikasi = ?');
    $stmt->execute([$newStatus, $userId, 'tenaga_medis', 'pending']);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => ($action === 'approve') ? 'Akun berhasil disetujui.' : 'Akun ditolak.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Akun tidak ditemukan atau sudah diproses.'
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
