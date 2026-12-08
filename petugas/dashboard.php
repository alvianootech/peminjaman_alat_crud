<?php
require_once __DIR__ . '/../config/database.php';
require_role(['petugas']);
$pageTitle = 'Dashboard Petugas';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard Petugas</h1>
<div class="card">
    <p>Selamat datang, <?= e($_SESSION['user']['nama']) ?>.</p><a class='btn' href='peminjaman/index.php'>Kelola Peminjaman</a> <a class='btn' href='pengembalian/index.php'>Kelola Pengembalian</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>