<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['peminjam']);
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pid = (int)$_POST['id_peminjaman'];
    try {
        $q = $pdo->prepare("SELECT * FROM peminjaman WHERE id=? AND id_peminjam=? AND status='dipinjam'");
        $q->execute([$pid, $_SESSION['user']['id']]);
        $p = $q->fetch();
        if (!$p) throw new Exception();
        $exists = $pdo->prepare("SELECT COUNT(*) FROM pengembalian WHERE id_peminjaman=? AND status='menunggu'");
        $exists->execute([$pid]);
        if ($exists->fetchColumn()) throw new Exception();
        $pdo->beginTransaction();
        $code = 'KMB-' . date('YmdHis') . '-' . random_int(10, 99);
        $pdo->prepare("INSERT INTO pengembalian(kode_pengembalian,id_peminjaman,tanggal_pengembalian,status,catatan) VALUES(?,?,CURDATE(),'menunggu',?)")->execute([$code, $pid, $_POST['catatan'] ?? '']);
        $rid = (int)$pdo->lastInsertId();
        $d = $pdo->prepare("SELECT id,jumlah FROM detail_peminjaman WHERE id_peminjaman=?");
        $d->execute([$pid]);
        foreach ($d as $item) {
            $pdo->prepare("INSERT INTO detail_pengembalian(id_pengembalian,id_detail_peminjaman,jumlah_kembali) VALUES(?,?,?)")->execute([$rid, $item['id'], $item['jumlah']]);
        }
        $pdo->commit();
        log_activity($pdo, 'Mengajukan pengembalian ' . $code);
        $_SESSION['flash_success'] = 'Pengajuan pengembalian berhasil dikirim.';
        go('index.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $_SESSION['flash_error'] = 'Tidak dapat mengajukan pengembalian. Pastikan pinjaman sedang dipinjam dan belum ada pengajuan menunggu.';
        go('index.php');
    }
}
$q = $pdo->prepare("SELECT p.*,a.nama_alat FROM peminjaman p JOIN detail_peminjaman d ON d.id_peminjaman=p.id JOIN alat a ON a.id=d.id_alat WHERE p.id_peminjam=? ORDER BY p.id DESC");
$q->execute([$_SESSION['user']['id']]);
$rows = $q->fetchAll();
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);
$pageTitle = 'Pengembalian';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Pengembalian Alat</h1>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px;"><?= e($success) ?></div><?php endif; ?>
<div class="card">
    <table>
        <tr>
            <th>Kode Pinjam</th>
            <th>Alat</th>
            <th>Status Pinjam</th>
            <th>Aksi</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['kode_peminjaman']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td><?php if ($r['status'] === 'dipinjam'): ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_peminjaman" value="<?= $r['id'] ?>"><input name="catatan" placeholder="Catatan"><button>Ajukan Pengembalian</button></form><?php endif; ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>