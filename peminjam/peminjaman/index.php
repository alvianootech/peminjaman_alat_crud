<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['peminjam']);
$q = $pdo->prepare("SELECT p.*,a.nama_alat,d.jumlah FROM peminjaman p JOIN detail_peminjaman d ON d.id_peminjaman=p.id JOIN alat a ON a.id=d.id_alat WHERE p.id_peminjam=? ORDER BY p.id DESC");
$q->execute([$_SESSION['user']['id']]);
$rows = $q->fetchAll();
$pageTitle = 'Peminjaman Saya';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Peminjaman Saya</h1>
<p><a class="btn" href="tambah.php">+ Ajukan Peminjaman</a></p>
<div class="card">
    <table>
        <tr>
            <th>Kode</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Rencana Kembali</th>
            <th>Keperluan</th>
            <th>Status</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['kode_peminjaman']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= $r['jumlah'] ?></td>
                <td><?= e($r['tanggal_pinjam']) ?></td>
                <td><?= e($r['tanggal_rencana_kembali']) ?></td>
                <td><?= e($r['keperluan'] ?: '-') ?></td>
                <td><?= e($r['status']) ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>