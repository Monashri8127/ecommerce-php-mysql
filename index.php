<?php require '../includes/config.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'];
    if ($a === 'add') $pdo->prepare('INSERT INTO products (name,description,price,stock,image) VALUES (?,?,?,?,?)')
        ->execute([trim($_POST['name']), $_POST['description'], (float)$_POST['price'], (int)$_POST['stock'], $_POST['image']]);
    if ($a === 'update') $pdo->prepare('UPDATE products SET price=?, stock=? WHERE id=?')->execute([(float)$_POST['price'], (int)$_POST['stock'], (int)$_POST['id']]);
    if ($a === 'delete') $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]);
    header('Location: /admin/index.php'); exit;
}
include '../includes/header.php';
$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll(); ?>
<p><a class="btn alt" href="/admin/orders.php">Manage Orders →</a></p>
<div class="panel narrow"><h2>Add Product</h2><form method="post"><input type="hidden" name="action" value="add">
<input name="name" placeholder="Name" required><input name="description" placeholder="Description">
<input name="price" type="number" step="0.01" placeholder="Price" required><input name="stock" type="number" placeholder="Stock" required>
<input name="image" placeholder="Image URL"><button>Add</button></form></div>
<div class="panel"><h2>Products</h2><table><tr><th>Name</th><th>Price</th><th>Stock</th><th></th></tr>
<?php foreach ($products as $p): ?>
<tr><form method="post"><input type="hidden" name="id" value="<?= $p['id'] ?>">
<td><?= e($p['name']) ?></td>
<td><input name="price" type="number" step="0.01" value="<?= e($p['price']) ?>"></td>
<td><input name="stock" type="number" value="<?= e($p['stock']) ?>"></td>
<td><button name="action" value="update">Save</button>
<button name="action" value="delete" class="danger" onclick="return confirm('Delete this product?')">Delete</button></td></form></tr>
<?php endforeach; ?></table></div>
<?php include '../includes/footer.php'; ?>
