<?php
require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['user'])) go('/');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $q = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'aktif' LIMIT 1");
    $q->execute([trim($_POST['username'] ?? '')]);
    $account = $q->fetch();
    if ($account && password_verify($_POST['password'] ?? '', $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $account['id'],
            'nama' => $account['nama'],
            'username' => $account['username'],
            'role' => $account['role'],
        ];
        log_activity($pdo, 'Login ke aplikasi');
        go('/');
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>
  <main class="content" style="max-width: 430px; margin: 7vh auto">
    <div class="card">
      <h1>Login Aplikasi</h1>
      <p class="muted">Masuk sesuai akun dan hak akses kamu.</p>
      <?php if ($error): ?>
        <div class="alert"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Username</label>
        <input name="username" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
      </form>
      <p class="muted">Akun demo: admin / password, petugas / password, peminjam / password.</p>
    </div>
  </main>
</body>
</html>
