<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$rows = $pdo->query("SELECT a.*,k.nama_kategori FROM alat a JOIN kategori k ON k.id=a.id_kategori ORDER BY a.id DESC")->fetchAll();
$pageTitle = 'Data Alat';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Data Alat</h1>
<p><a class="btn" href="tambah.php">+ Tambah Alat</a></p>
<div class="card">
    <table>
        <tr>
            <th>Gambar</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Total</th>
            <th>Tersedia</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($rows as $r): ?><tr>
                <td><?php if (!empty($r['gambar'])): ?><img class="alat-thumbnail" src="<?= BASE ?>/<?= e($r['gambar']) ?>" alt="<?= e($r['nama_alat']) ?>"><?php else: ?><span class="muted">-</span><?php endif; ?></td>
                <td><?= e($r['kode_alat']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= e($r['nama_kategori']) ?></td>
                <td><?= $r['jumlah_total'] ?></td>
                <td><?= $r['jumlah_tersedia'] ?></td>
                <td><?= e($r['kondisi']) ?></td>
                <td class="actions"><a class="btn" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
                    <form method="post" action="hapus.php" onsubmit="return confirm('Hapus alat?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn-danger">Hapus</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>