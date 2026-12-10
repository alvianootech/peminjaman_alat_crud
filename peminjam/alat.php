<?php
require_once __DIR__ . '/../config/database.php';
require_role(['peminjam']);
$categoryId = (int)($_GET['kategori'] ?? 0);
$sql = "SELECT a.*,k.nama_kategori FROM alat a JOIN kategori k ON k.id=a.id_kategori WHERE a.jumlah_tersedia>0 AND a.kondisi='baik'";
$params = [];
if ($categoryId > 0) {
    $sql .= " AND k.id=?";
    $params[] = $categoryId;
}
$sql .= " ORDER BY a.nama_alat";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$pageTitle = 'Daftar Alat';
require __DIR__ . '/../includes/header.php'; ?>
<h1>Daftar Alat</h1>
<?php if ($categoryId > 0): ?><p><a class="btn btn-muted" href="dashboard.php">Semua Kategori</a></p><?php endif; ?>
<div class="alat-grid">
    <?php foreach ($rows as $r): ?>
        <article class="alat-card">
            <div class="alat-card-image">
                <?php if (!empty($r['gambar'])): ?>
                    <img src="<?= BASE ?>/<?= e($r['gambar']) ?>" alt="<?= e($r['nama_alat']) ?>">
                <?php else: ?>
                    <div class="alat-card-placeholder">No Image</div>
                <?php endif; ?>
                <span class="alat-card-category"><?= e($r['nama_kategori']) ?></span>
                <span class="alat-card-stock">Tersedia <?= (int)$r['jumlah_tersedia'] ?></span>
            </div>
            <div class="alat-card-body">
                <div class="alat-card-name"><?= e($r['nama_alat']) ?></div>
                <?php if (!empty($r['merk'])): ?>
                    <div class="alat-card-meta"><?= e($r['merk']) ?></div>
                <?php endif; ?>
                <div class="alat-card-description"><?= e($r['deskripsi'] ?: 'Alat siap dipinjam.') ?></div>
                <?php if (!empty($r['lokasi'])): ?>
                    <div class="alat-card-location"><?= e($r['lokasi']) ?></div>
                <?php endif; ?>
                <a class="alat-card-button" href="peminjaman/tambah.php?id_alat=<?= (int)$r['id'] ?>">Ajukan Peminjaman</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>