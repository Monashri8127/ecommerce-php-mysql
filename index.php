<?php include 'header.php';
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare('SELECT * FROM products WHERE name LIKE ? ORDER BY created_at DESC');
$st->execute(["%$q%"]); $products = $st->fetchAll(); ?>
<form method="get"><input name="q" placeholder="Search products…" value="<?= e($q) ?>"></form><br>
<div class="grid">
<?php foreach ($products as $p): ?>
  <div class="card"><img src="<?= e($p['image']) ?>" alt=""><div>
    <b><?= e($p['name']) ?></b><small><?= e($p['description']) ?></small>
    <span class="price"><?= money($p['price']) ?></span>
    <small><?= $p['stock'] > 0 ? e($p['stock']) . ' in stock' : 'Out of stock' ?></small>
    <form method="post" action="/cart.php"><input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button <?= $p['stock'] < 1 ? 'disabled' : '' ?>>Add to Cart</button></form>
  </div></div>
<?php endforeach; if (!$products) echo '<p>No products found.</p>'; ?>
</div>
<?php include 'footer.php'; ?>
