<?php
require_once __DIR__ . '/../config/database.php';
require_role(['admin']);
$counts = [];
foreach (['users', 'kategori', 'alat', 'peminjaman', 'pengembalian'] as $t) $counts[$t] = (int)$pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
$pageTitle = 'Dashboard Admin';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard Admin</h1>
<div class="grid">
    <?php foreach ($counts as $name => $count): ?><div class="card">
            <div class="muted"><?= e(ucfirst($name)) ?></div>
            <div class="stat"><?= $count ?></div>
        </div><?php endforeach; ?>
</div>
<div class="card">Gunakan menu di sebelah kiri untuk mengelola pengguna, kategori, alat, dan melihat aktivitas.</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>