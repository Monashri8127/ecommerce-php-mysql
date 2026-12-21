<?php require 'config.php'; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([strtolower(trim($_POST['email']))]); $u = $st->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
        header('Location: ' . ($u['role'] === 'admin' ? '/admin.php' : '/index.php')); exit;
    }
    $error = 'Invalid email or password';
}
include 'header.php'; ?>
<div class="panel narrow"><h2>Login</h2><p class="msg"><?= e($error) ?></p>
<form method="post"><input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required><button>Login</button></form></div>
<?php include 'footer.php'; ?>
