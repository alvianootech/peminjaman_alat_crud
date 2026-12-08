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
  <title>Login - Peminjaman Alat</title>
  <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body class="login-page">
  <div class="login-wrap">
    <div class="login-card">
      <div class="login-brand">
        <h1>Peminjaman Alat</h1>
        <p>Sistem Manajemen Peminjaman Alat Terpadu</p>
      </div>
      <div class="login-form">
        <?php if ($error): ?>
          <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="on">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <label for="username">Username</label>
          <input 
            type="text" 
            id="username" 
            name="username" 
            autocomplete="username"
            required 
            autofocus
            placeholder="Masukkan username">
          <label for="password">Password</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            autocomplete="current-password"
            required
            placeholder="Masukkan password">
          <button type="submit">Login</button>
        </form>
        <div class="login-register">
          Belum punya akun?
          <a href="<?= BASE ?>/auth/register.php">Buat akun</a>
        </div>
        <div class="login-demo">
          <strong>Akun Demo:</strong><br>
          admin / password · petugas / password · peminjam / password
        </div>
      </div>
    </div>
  </div>
  <script defer src="<?= BASE ?>/assets/js/app.js"></script>
</body>
</html>
