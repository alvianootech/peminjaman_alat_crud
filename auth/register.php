<?php
require_once __DIR__ . '/../config/database.php';

if (!empty($_SESSION['user'])) go('/');

$error = '';
$success = '';
$data = [
    'nama' => '',
    'username' => '',
    'email' => '',
    'no_hp' => '',
    'alamat' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $data = [
        'nama' => trim($_POST['nama'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'no_hp' => trim($_POST['no_hp'] ?? ''),
        'alamat' => trim($_POST['alamat'] ?? ''),
    ];
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';

    if ($data['nama'] === '' || $data['username'] === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif (!hash_equals($password, $passwordConfirmation)) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]+$/', $data['username'])) {
        $error = 'Username hanya boleh berisi huruf, angka, titik, garis bawah, atau strip.';
    } elseif ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            $check->execute([$data['username']]);

            if ($check->fetch()) {
                $error = 'Username sudah digunakan.';
            } else {
                $insert = $pdo->prepare(
                    "INSERT INTO users(nama, username, password, email, no_hp, alamat, role, status)
                    VALUES(?, ?, ?, ?, ?, ?, 'peminjam', 'aktif')"
                );
                $insert->execute([
                    $data['nama'],
                    $data['username'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $data['email'] !== '' ? $data['email'] : null,
                    $data['no_hp'] !== '' ? $data['no_hp'] : null,
                    $data['alamat'] !== '' ? $data['alamat'] : null,
                ]);

                $data = [
                    'nama' => '',
                    'username' => '',
                    'email' => '',
                    'no_hp' => '',
                    'alamat' => '',
                ];
                $success = 'Akun berhasil dibuat. Silakan login.';
            }
        } catch (Throwable $e) {
            $error = 'Akun gagal dibuat. Silakan coba lagi.';
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun - Peminjaman Alat</title>
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>

<body class="login-page">
    <div class="login-wrap register-wrap">
        <div class="login-card">
            <div class="login-brand">
                <h1>Buat Akun</h1>
                <p>Daftar sebagai peminjam alat</p>
            </div>
            <div class="login-form">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= e($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>
                <form method="post" autocomplete="on">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" autocomplete="name" required autofocus placeholder="Masukkan nama lengkap" value="<?= e($data['nama']) ?>">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" autocomplete="username" required placeholder="Masukkan username" value="<?= e($data['username']) ?>">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="nama@example.com" value="<?= e($data['email']) ?>">

                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" autocomplete="tel" placeholder="Masukkan nomor HP" value="<?= e($data['no_hp']) ?>">

                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" autocomplete="street-address" placeholder="Masukkan alamat"><?= e($data['alamat']) ?></textarea>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required minlength="6" placeholder="Minimal 6 karakter">

                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required minlength="6" placeholder="Ulangi password">

                    <button type="submit">Buat Akun</button>
                </form>
                <div class="login-register">
                    Sudah punya akun?
                    <a href="<?= BASE ?>/auth/login.php">Login</a>
                </div>
            </div>
        </div>
    </div>
    <script defer src="<?= BASE ?>/assets/js/app.js"></script>
</body>

</html>