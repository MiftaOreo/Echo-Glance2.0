<?php
/**
 * ECHO-GLANCE API — Get Notifications
 * Returns notifications as JSON
 * Params: ?today=1, ?unread=1, ?limit=20, ?page=1, ?layer=all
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

    // Today filter
    if (isset($_GET['today']) && $_GET['today'] == '1') {
        $where[] = 'DATE(n.timestamp) = CURDATE()';
    }

    // Date range filter
    if (!empty($_GET['from'])) {
        $where[] = 'DATE(n.timestamp) >= ?';
        $params[] = $_GET['from'];
    }
    if (!empty($_GET['to'])) {
        $where[] = 'DATE(n.timestamp) <= ?';
        $params[] = $_GET['to'];
    }

    // Unread filter
    if (isset($_GET['unread']) && $_GET['unread'] == '1') {
        $where[] = 'n.is_read = 0';
    }

    // Layer filter (match with command_history)
    $layerFilter = $_GET['layer'] ?? 'all';

    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    // Count total
    $countSql = "SELECT COUNT(*) as total FROM notifications n $whereClause";
    $countStmt = $db->prepare($countSql);
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];

    // Pagination
    $limit = min((int)($_GET['limit'] ?? 20), 100);
    $page = max((int)($_GET['page'] ?? 1), 1);
    $offset = ($page - 1) * $limit;

    $sql = "SELECT n.* FROM notifications n $whereClause ORDER BY n.timestamp DESC LIMIT $limit OFFSET $offset";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $notifications = $stmt->fetchAll();

    // Count unread
    $unreadStmt = $db->prepare('SELECT COUNT(*) as unread FROM notifications WHERE is_read = 0');
    $unreadStmt->execute();
    $unreadCount = $unreadStmt->fetch()['unread'];

    echo json_encode([
        'success' => true,
        'data' => $notifications,
        'total' => (int)$total,
        'unread_count' => (int)$unreadCount,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($total / $limit)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
