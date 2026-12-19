<?php require 'includes/config.php';
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $a = $_POST['action'] ?? '';
    $st = $pdo->prepare('SELECT stock FROM products WHERE id=?'); $st->execute([$id]); $p = $st->fetch();
    if ($p) {
        $cur = $_SESSION['cart'][$id] ?? 0;
        if ($a === 'add' || $a === 'inc') $_SESSION['cart'][$id] = min($cur + 1, $p['stock']);
        if ($a === 'dec') $_SESSION['cart'][$id] = $cur - 1;
        if ($a === 'remove') $_SESSION['cart'][$id] = 0;
        if ($_SESSION['cart'][$id] < 1) unset($_SESSION['cart'][$id]);
    }
    header('Location: ' . ($a === 'add' ? '/index.php' : '/cart.php')); exit;
}
include 'includes/header.php';
$items = []; $total = 0;
if ($_SESSION['cart']) {
    $ids = array_keys($_SESSION['cart']);
    $st = $pdo->prepare('SELECT * FROM products WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
    $st->execute($ids);
    foreach ($st->fetchAll() as $p) { $p['qty'] = $_SESSION['cart'][$p['id']]; $total += $p['price'] * $p['qty']; $items[] = $p; }
} ?>
<div class="panel"><h2>Your Cart</h2>
<?php if (!$items): ?><p>Your cart is empty.</p><?php else: ?>
<table><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
<?php foreach ($items as $i): ?>
<tr><td><?= e($i['name']) ?></td><td><?= money($i['price']) ?></td><td>
  <?php foreach (['dec' => '−', 'inc' => '+'] as $act => $sym): ?>
  <form method="post" class="inline"><input type="hidden" name="id" value="<?= $i['id'] ?>">
  <input type="hidden" name="action" value="<?= $act ?>"><button class="alt"><?= $sym ?></button></form>
  <?= $act === 'dec' ? ' ' . $i['qty'] . ' ' : '' ?><?php endforeach; ?></td>
  <td><?= money($i['price'] * $i['qty']) ?></td></tr>
<?php endforeach; ?>
<tr><th colspan="3">Total</th><th><?= money($total) ?></th></tr></table><br>
<a class="btn" href="/checkout.php">Proceed to Checkout</a>
<?php endif; ?></div>
<?php include 'includes/footer.php'; ?>
