<?php
require_once __DIR__ . '/../config/database.php';
require_role(['peminjam']);
$rows = $pdo->query("SELECT a.*,k.nama_kategori FROM alat a JOIN kategori k ON k.id=a.id_kategori WHERE a.jumlah_tersedia>0 AND a.kondisi='baik' ORDER BY a.nama_alat")->fetchAll();
$pageTitle = 'Daftar Alat';
require __DIR__ . '/../includes/header.php'; ?>
<h1>Daftar Alat</h1>
<div class="card">
    <table>
        <tr>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th>Kondisi</th>
            <th>Tersedia</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= e($r['nama_kategori']) ?></td>
                <td><?= e($r['kondisi']) ?></td>
                <td><?= $r['jumlah_tersedia'] ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>