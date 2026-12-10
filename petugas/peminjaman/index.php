<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['petugas']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $action = $_POST['action'];
    if (in_array($action, ['dipinjam', 'ditolak'], true)) {
        try {
            $pdo->beginTransaction();
            $q = $pdo->prepare("SELECT * FROM peminjaman WHERE id=? AND status='menunggu' FOR UPDATE");
            $q->execute([$id]);
            $loan = $q->fetch();
            if (!$loan) throw new Exception('Pengajuan sudah diproses.');
            if ($action === 'dipinjam') {
                $details = $pdo->prepare("SELECT id_alat,jumlah FROM detail_peminjaman WHERE id_peminjaman=?");
                $details->execute([$id]);
                foreach ($details as $item) {
                    $stock = $pdo->prepare("SELECT jumlah_tersedia FROM alat WHERE id=? FOR UPDATE");
                    $stock->execute([$item['id_alat']]);
                    $available = $stock->fetchColumn();
                    if ($available === false || (int)$available < (int)$item['jumlah']) {
                        throw new Exception('Stok alat tidak mencukupi.');
                    }
                    $pdo->prepare("UPDATE alat SET jumlah_tersedia=jumlah_tersedia-? WHERE id=?")
                        ->execute([(int)$item['jumlah'], (int)$item['id_alat']]);
                }
            }
            $q = $pdo->prepare("UPDATE peminjaman SET status=?,id_petugas=?,catatan_petugas=? WHERE id=?");
            $q->execute([$action, $_SESSION['user']['id'], trim($_POST['catatan'] ?? ''), $id]);
            $pdo->commit();
            log_activity($pdo, 'Memproses peminjaman ID ' . $id . ' menjadi ' . $action);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Tidak dapat memproses pengajuan: stok mungkin tidak cukup atau pengajuan sudah diproses.';
        }
    }
}
$rows = $pdo->query("SELECT p.*,u.nama AS peminjam,a.nama_alat,d.jumlah FROM peminjaman p JOIN users u ON u.id=p.id_peminjam JOIN detail_peminjaman d ON d.id_peminjaman=p.id JOIN alat a ON a.id=d.id_alat ORDER BY p.id DESC")->fetchAll();
$pageTitle = 'Kelola Peminjaman';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Kelola Peminjaman</h1><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<div class="card">
    <table>
        <tr>
            <th>Kode</th>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Keperluan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Proses</th>
        </tr>
        <?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['kode_peminjaman']) ?></td>
                <td><?= e($r['peminjam']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= $r['jumlah'] ?></td>
                <td><?= e($r['keperluan'] ?: '-') ?></td>
                <td><?= e($r['tanggal_pinjam']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td><?php if ($r['status'] === 'menunggu'): ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input name="catatan" placeholder="Catatan (opsional)"><button name="action" value="dipinjam">Setujui</button><button class="btn-danger" name="action" value="ditolak">Tolak</button></form><?php endif; ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>