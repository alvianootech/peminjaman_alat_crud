<?php
require_once __DIR__ . '/../config/database.php';
require_role(['peminjam']);
$categories = $pdo->query("SELECT k.*, COUNT(a.id) AS jumlah_alat FROM kategori k LEFT JOIN alat a ON a.id_kategori=k.id WHERE a.jumlah_tersedia>0 GROUP BY k.id ORDER BY k.nama_kategori")->fetchAll();
$pageTitle = 'Dashboard Peminjam';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard Peminjam</h1>
<div class="card">
    <p>Selamat datang, <?= e($_SESSION['user']['nama']) ?>.</p><a class='btn' href='alat.php'>Lihat Daftar Alat</a> <a class='btn' href='peminjaman/index.php'>Peminjaman Saya</a>
</div>
<h2 class="category-heading">Kategori</h2>
<div class="category-grid">
    <?php foreach ($categories as $category): ?>
        <a class="category-card" href="alat.php?kategori=<?= $category['id'] ?>">
            <?php if (!empty($category['gambar'])): ?>
                <img src="<?= BASE ?>/<?= e($category['gambar']) ?>" alt="<?= e($category['nama_kategori']) ?>">
            <?php else: ?>
                <div class="category-placeholder">No Image</div>
            <?php endif; ?>
            <div class="category-name"><?= e($category['nama_kategori']) ?></div>
            <div class="category-count"><?= (int)$category['jumlah_alat'] ?> alat</div>
        </a>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>