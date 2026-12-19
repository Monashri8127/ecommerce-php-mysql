<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ShopEasy</title><link rel="stylesheet" href="/style.css"></head><body>
<header><h1><a href="/index.php">🛒 ShopEasy</a></h1>
<a href="/index.php">Shop</a>
<a href="/cart.php">Cart (<?= cart_count() ?>)</a>
<?php if (logged_in()): ?>
  <a href="/orders.php">My Orders</a>
  <?php if (is_admin()): ?><a href="/admin/index.php">Admin</a><?php endif; ?>
  <span>Hi, <?= e($_SESSION['user']['name']) ?></span><a href="/logout.php">Logout</a>
<?php else: ?><a href="/login.php">Login</a><a href="/register.php">Register</a><?php endif; ?>
</header><main>
