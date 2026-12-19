<?php require 'includes/config.php'; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); $email = strtolower(trim($_POST['email'])); $pw = $_POST['password'];
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) $error = 'Enter a name, valid email and a 6+ character password';
    else {
        $st = $pdo->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]);
        if ($st->fetch()) $error = 'Email already registered';
        else {
            $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)')->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
            $_SESSION['user'] = ['id' => $pdo->lastInsertId(), 'name' => $name, 'role' => 'user'];  // role is always "user"
            header('Location: /index.php'); exit;
        }
    }
}
include 'includes/header.php'; ?>
<div class="panel narrow"><h2>Register</h2><p class="msg"><?= e($error) ?></p>
<form method="post"><input name="name" placeholder="Name" required><input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password (6+ chars)" required><button>Create account</button></form></div>
<?php include 'includes/footer.php'; ?>
