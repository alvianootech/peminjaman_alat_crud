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
    log_activity($pdo, "Gagal login. Percobaan username: " . ($_POST['username'] ?? 'unknown'), $account['id'] ?? 0);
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
          <div class="password-field">
            <input 
              type="password" 
              id="password" 
              name="password" 
              autocomplete="current-password"
              required
              placeholder="Masukkan password">
            <button type="button" class="password-toggle" aria-label="Toggle password visibility">
              <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
              <svg class="eye-off-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
              </svg>
            </button>
          </div>
          <button type="submit">Login</button>
        </form>
        <div class="login-register">
          Belum punya akun?
          <a href="<?= BASE ?>/auth/register.php">Buat akun</a>
          <span style="margin: 0 8px; color: var(--text-muted);">·</span>
          <a href="<?= BASE ?>/auth/lupa_password.php">Lupa password?</a>
        </div>
        <div class="login-demo">
          <strong>Akun Demo:</strong><br>
          admin / password · petugas / password · peminjam / password
        </div>
      </div>
    </div>
  </div>
  <script defer src="<?= BASE ?>/assets/js/app.js?v=<?= filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>
</body>
</html>
