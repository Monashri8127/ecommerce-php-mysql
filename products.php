<?php // REST-style JSON API: GET (public) | POST, PUT, DELETE (admin only)
require '../includes/config.php'; header('Content-Type: application/json');
$m = $_SERVER['REQUEST_METHOD']; $in = json_decode(file_get_contents('php://input'), true) ?? []; $id = (int)($_GET['id'] ?? 0);
if ($m === 'GET') {
    if ($id) { $st = $pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([$id]); echo json_encode($st->fetch() ?: null); }
    else echo json_encode($pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll());
    exit;
}
if (!is_admin()) { http_response_code(403); echo json_encode(['error' => 'Admins only']); exit; }
if ($m === 'POST') {
    $pdo->prepare('INSERT INTO products (name,description,price,stock,image) VALUES (?,?,?,?,?)')
        ->execute([$in['name'] ?? '', $in['description'] ?? '', $in['price'] ?? 0, $in['stock'] ?? 0, $in['image'] ?? '']);
    http_response_code(201); echo json_encode(['id' => $pdo->lastInsertId()]);
} elseif ($m === 'PUT' && $id) {
    $pdo->prepare('UPDATE products SET name=COALESCE(?,name), description=COALESCE(?,description), price=COALESCE(?,price), stock=COALESCE(?,stock), image=COALESCE(?,image) WHERE id=?')
        ->execute([$in['name'] ?? null, $in['description'] ?? null, $in['price'] ?? null, $in['stock'] ?? null, $in['image'] ?? null, $id]);
    echo json_encode(['ok' => true]);
} elseif ($m === 'DELETE' && $id) {
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]); echo json_encode(['ok' => true]);
} else { http_response_code(400); echo json_encode(['error' => 'Bad request']); }
