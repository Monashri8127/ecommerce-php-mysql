<?php // GET: own orders (admin: all orders) | PUT ?id=: update status (admin only)
require '../includes/config.php'; header('Content-Type: application/json');
if (!logged_in()) { http_response_code(401); echo json_encode(['error' => 'Please log in']); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = 'SELECT * FROM orders' . (is_admin() ? '' : ' WHERE user_id=' . (int)$_SESSION['user']['id']) . ' ORDER BY created_at DESC';
    $orders = $pdo->query($sql)->fetchAll();
    foreach ($orders as &$o) { $st = $pdo->prepare('SELECT name,price,qty FROM order_items WHERE order_id=?'); $st->execute([$o['id']]); $o['items'] = $st->fetchAll(); }
    echo json_encode($orders);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT' && is_admin()) {
    $in = json_decode(file_get_contents('php://input'), true) ?? [];
    if (!in_array($in['status'] ?? '', ['Placed', 'Shipped', 'Delivered', 'Cancelled'])) { http_response_code(400); echo json_encode(['error' => 'Invalid status']); exit; }
    $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$in['status'], (int)($_GET['id'] ?? 0)]); echo json_encode(['ok' => true]);
} else { http_response_code(403); echo json_encode(['error' => 'Not allowed']); }
