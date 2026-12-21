<?php require 'config.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['status'], ['Placed', 'Shipped', 'Delivered', 'Cancelled'])) {
    $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'], (int)$_POST['id']]);
    header('Location: /admin_orders.php'); exit;
}
include 'header.php';
$orders = $pdo->query('SELECT o.*, u.name AS customer, GROUP_CONCAT(CONCAT(i.name," ×",i.qty) SEPARATOR ", ") AS items
  FROM orders o JOIN users u ON u.id=o.user_id JOIN order_items i ON i.order_id=o.id GROUP BY o.id ORDER BY o.created_at DESC')->fetchAll(); ?>
<p><a class="btn alt" href="/admin.php">← Products</a></p>
<div class="panel"><h2>All Orders</h2><table><tr><th>#</th><th>Customer</th><th>Items</th><th>Total</th><th>Address</th><th>Status</th></tr>
<?php foreach ($orders as $o): ?>
<tr><td><?= $o['id'] ?></td><td><?= e($o['customer']) ?></td><td><?= e($o['items']) ?></td><td><?= money($o['total']) ?></td>
<td><?= e($o['address']) ?></td><td><form method="post"><input type="hidden" name="id" value="<?= $o['id'] ?>">
<select name="status" onchange="this.form.submit()">
<?php foreach (['Placed', 'Shipped', 'Delivered', 'Cancelled'] as $s) echo '<option' . ($s === $o['status'] ? ' selected' : '') . '>' . $s . '</option>'; ?>
</select></form></td></tr>
<?php endforeach; ?></table></div>
<?php include 'footer.php'; ?>
