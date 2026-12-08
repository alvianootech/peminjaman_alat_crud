<?php
require_once __DIR__ . '/../config/database.php';
require_role(['peminjam']);
$pageTitle = 'Dashboard Peminjam';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard Peminjam</h1>
<div class="card">
    <p>Selamat datang, <?= e($_SESSION['user']['nama']) ?>.</p><a class='btn' href='alat.php'>Lihat Daftar Alat</a> <a class='btn' href='peminjaman/index.php'>Peminjaman Saya</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>