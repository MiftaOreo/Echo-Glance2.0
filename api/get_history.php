<?php
/**
 * ECHO-GLANCE API — Get Command History
 * Params: ?page=1&limit=10&layer=all&search=&export=csv&from=&to=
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

    // Layer filter
    $layer = $_GET['layer'] ?? 'all';
    if ($layer === 'layer_1' || $layer === 'layer_2') {
        $where[] = 'layer = ?';
        $params[] = $layer;
    }

    // Search
    $search = trim($_GET['search'] ?? '');
    if (!empty($search)) {
        $where[] = 'command_text LIKE ?';
        $params[] = '%' . $search . '%';
    }

    // Date range
    if (!empty($_GET['from'])) {
        $where[] = 'DATE(timestamp) >= ?';
        $params[] = $_GET['from'];
    }
    if (!empty($_GET['to'])) {
        $where[] = 'DATE(timestamp) <= ?';
        $params[] = $_GET['to'];
    }

    // Today filter
    if (isset($_GET['today']) && $_GET['today'] == '1') {
        $where[] = 'DATE(timestamp) = CURDATE()';
    }

    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    // CSV export
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="command_history_' . date('Y-m-d') . '.csv"');

        $sql = "SELECT id, command_text, layer, response_time_ms, timestamp FROM command_history $whereClause ORDER BY timestamp DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $output = fopen('php://output', 'w');
        fputcsv($output, ['No', 'Command', 'Layer', 'Response Time (ms)', 'Timestamp']);

        $no = 1;
        while ($row = $stmt->fetch()) {
            fputcsv($output, [
                $no++,
                $row['command_text'],
                $row['layer'] === 'layer_1' ? 'Layer 1' : 'Layer 2',
                $row['response_time_ms'],
                date('d-m-Y H:i:s', strtotime($row['timestamp']))
            ]);
        }
        fclose($output);
        exit;
    }

    // Count total
    $countSql = "SELECT COUNT(*) as total FROM command_history $whereClause";
    $countStmt = $db->prepare($countSql);
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];

    // Pagination
    $limit = min((int)($_GET['limit'] ?? 10), 100);
    $page = max((int)($_GET['page'] ?? 1), 1);
    $offset = ($page - 1) * $limit;

    $sql = "SELECT * FROM command_history $whereClause ORDER BY timestamp DESC LIMIT $limit OFFSET $offset";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'total' => (int)$total,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($total / $limit)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
