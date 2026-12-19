<?php require 'includes/config.php'; require_login();
$cart = $_SESSION['cart'] ?? []; if (!$cart) { header('Location: /cart.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    if ($address === '') $error = 'Delivery address is required';
    else try {
        $pdo->beginTransaction();
        $total = 0; $lines = [];
        foreach ($cart as $pid => $qty) {   // price & stock always read from DB, rows locked
            $st = $pdo->prepare('SELECT * FROM products WHERE id=? FOR UPDATE'); $st->execute([$pid]); $p = $st->fetch();
            if (!$p || $p['stock'] < $qty) throw new Exception('Not enough stock for ' . ($p['name'] ?? 'an item'));
            $lines[] = [$p, $qty]; $total += $p['price'] * $qty;
        }
        $pdo->prepare('INSERT INTO orders (user_id,total,address) VALUES (?,?,?)')->execute([$_SESSION['user']['id'], $total, $address]);
        $oid = $pdo->lastInsertId();
        foreach ($lines as [$p, $qty]) {
            $pdo->prepare('INSERT INTO order_items (order_id,product_id,name,price,qty) VALUES (?,?,?,?,?)')->execute([$oid, $p['id'], $p['name'], $p['price'], $qty]);
            $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id=?')->execute([$qty, $p['id']]);
        }
        $pdo->commit(); $_SESSION['cart'] = [];
        header('Location: /orders.php?placed=1'); exit;
    } catch (Exception $ex) { $pdo->rollBack(); $error = $ex->getMessage(); }
}
include 'includes/header.php'; ?>
<div class="panel narrow"><h2>Checkout</h2><p class="msg"><?= e($error) ?></p>
<form method="post"><textarea name="address" placeholder="Delivery address" required></textarea>
<button>Place Order</button></form></div>
<?php include 'includes/footer.php'; ?>
