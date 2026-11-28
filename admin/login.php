<?php
require __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    $stmt = db()->prepare("SELECT id, password_hash FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_username'] = $username;
        header('Location: ' . base_url() . '/admin/');
        exit;
    }
    $error = 'Wrong username or password.';
}

admin_header('Login');
?>
<div class="login-card">
  <h1>Admin Login</h1>
  <?php if ($error): ?><p class="error-msg"><?= h($error) ?></p><?php endif; ?>
  <form method="post" action="<?= base_url() ?>/admin/login.php">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autofocus>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit" class="btn btn-primary">Login</button>
  </form>
  <p class="muted small">Default login: admin / admin123 &mdash; change it after first login (Dashboard &rarr; Change Password).</p>
</div>
<?php admin_footer(); ?>
