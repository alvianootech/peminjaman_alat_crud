<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['petugas']);
$rows = $pdo->query("SELECT p.kode_peminjaman,u.nama,a.nama_alat,d.jumlah,p.tanggal_pinjam,p.tanggal_rencana_kembali,p.status,p.keperluan FROM peminjaman p JOIN users u ON u.id=p.id_peminjam JOIN detail_peminjaman d ON d.id_peminjaman=p.id JOIN alat a ON a.id=d.id_alat ORDER BY p.id DESC")->fetchAll();
$pageTitle = 'Laporan Peminjaman';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Laporan Peminjaman</h1>
<p><button onclick="window.print()">Cetak Laporan</button></p>
<div class="card">
    <table>
        <tr>
            <th>Kode</th>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Rencana Kembali</th>
            <th>Keperluan</th>
            <th>Status</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['kode_peminjaman']) ?></td>
                <td><?= e($r['nama']) ?></td>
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