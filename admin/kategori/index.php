<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$rows = $pdo->query("SELECT * FROM kategori ORDER BY id DESC")->fetchAll();
$pageTitle = 'Kategori';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Kategori Alat</h1>
<p><a class="btn" href="tambah.php">+ Tambah Kategori</a></p>
<div class="card">
    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($rows as $i => $r): ?><tr>
                <td><?= $i + 1 ?></td>
                <td><?php if (!empty($r['gambar'])): ?><img class="kategori-thumbnail" src="<?= BASE ?>/<?= e($r['gambar']) ?>" alt="<?= e($r['nama_kategori']) ?>"><?php else: ?><span class="muted">-</span><?php endif; ?></td>
                <td><?= e($r['nama_kategori']) ?></td>
                <td><?= e($r['deskripsi']) ?></td>
                <td class="actions"><a class="btn" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
                    <form method="post" action="hapus.php" onsubmit="return confirm('Hapus kategori?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn-danger">Hapus</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>