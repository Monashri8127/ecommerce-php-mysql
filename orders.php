<?php include 'header.php'; require_login();
$st = $pdo->prepare('SELECT o.*, GROUP_CONCAT(CONCAT(i.name," ×",i.qty) SEPARATOR ", ") AS items
  FROM orders o JOIN order_items i ON i.order_id=o.id WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC');
$st->execute([$_SESSION['user']['id']]); $orders = $st->fetchAll(); ?>
<div class="panel"><h2>My Orders</h2>
<?php if (isset($_GET['placed'])) echo '<p class="ok">Order placed successfully!</p>'; ?>
<table><tr><th>#</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th></tr>
<?php foreach ($orders as $o): ?>
<tr><td><?= $o['id'] ?></td><td><?= e(substr($o['created_at'], 0, 10)) ?></td><td><?= e($o['items']) ?></td>
<td><?= money($o['total']) ?></td><td><?= e($o['status']) ?></td></tr>
<?php endforeach; ?></table></div>
<?php include 'footer.php'; ?>
