<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['petugas']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rid = (int)$_POST['id'];
    try {
        $pdo->beginTransaction();
        $q = $pdo->prepare("SELECT * FROM pengembalian WHERE id=? AND status='menunggu' FOR UPDATE");
        $q->execute([$rid]);
        $ret = $q->fetch();
        if (!$ret) throw new Exception();
        $d = $pdo->prepare("SELECT dp.id_alat,dp.jumlah,dr.jumlah_kembali,dr.kondisi_alat FROM detail_pengembalian dr JOIN detail_peminjaman dp ON dp.id=dr.id_detail_peminjaman WHERE dr.id_pengembalian=?");
        $d->execute([$rid]);
        foreach ($d as $item) {
            $qty = (int)$item['jumlah_kembali'];
            if ($item['kondisi_alat'] === 'baik') {
                $pdo->prepare("UPDATE alat SET jumlah_tersedia=LEAST(jumlah_total,jumlah_tersedia+?) WHERE id=?")->execute([$qty, $item['id_alat']]);
            }
        }
        $pdo->prepare("UPDATE pengembalian SET status='diterima',id_petugas=? WHERE id=?")->execute([$_SESSION['user']['id'], $rid]);
        $pdo->prepare("UPDATE peminjaman SET status='selesai' WHERE id=?")->execute([$ret['id_peminjaman']]);
        $pdo->commit();
        log_activity($pdo, 'Menerima pengembalian dengan kode ' . $ret['kode_pengembalian']);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
    }
    go('index.php');
}
$rows = $pdo->query("SELECT r.*,p.kode_peminjaman,u.nama AS peminjam FROM pengembalian r JOIN peminjaman p ON p.id=r.id_peminjaman JOIN users u ON u.id=p.id_peminjam ORDER BY r.id DESC")->fetchAll();
$pageTitle = 'Kelola Pengembalian';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Kelola Pengembalian</h1>
<div class="card">
    <table>
        <tr>
            <th>Kode Kembali</th>
            <th>Kode Pinjam</th>
            <th>Peminjam</th>
            <th>Tanggal</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['kode_pengembalian']) ?></td>
                <td><?= e($r['kode_peminjaman']) ?></td>
                <td><?= e($r['peminjam']) ?></td>
                <td><?= e($r['tanggal_pengembalian']) ?></td>
                <td><?= e($r['catatan']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td><?php if ($r['status'] === 'menunggu'): ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button>Terima Pengembalian</button></form><?php endif; ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>