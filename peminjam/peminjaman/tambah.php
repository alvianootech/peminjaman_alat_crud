<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['peminjam']);
$error = '';
$selectedAlat = (int)($_GET['id_alat'] ?? 0);
$tools = $pdo->query("SELECT id,nama_alat,jumlah_tersedia,gambar,merk,lokasi FROM alat WHERE jumlah_tersedia>0 AND kondisi='baik' ORDER BY nama_alat")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $alatId = (int)$_POST['id_alat'];
        $jumlah = (int)$_POST['jumlah'];
        $pdo->beginTransaction();
        $q = $pdo->prepare("SELECT jumlah_tersedia FROM alat WHERE id=? FOR UPDATE");
        $q->execute([$alatId]);
        $a = $q->fetch();
        if (!$a || $jumlah < 1 || $jumlah > (int)$a['jumlah_tersedia']) throw new Exception('Stok tidak mencukupi.');
        $kode = 'PJM-' . date('YmdHis') . '-' . random_int(10, 99);
        $pdo->prepare("INSERT INTO peminjaman(kode_peminjaman,id_peminjam,tanggal_pengajuan,tanggal_pinjam,tanggal_rencana_kembali,keperluan) VALUES(?,?,CURDATE(),?,?,?)")
            ->execute([$kode, $_SESSION['user']['id'], $_POST['tanggal_pinjam'], $_POST['tanggal_kembali'], $_POST['keperluan']]);
        $pid = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO detail_peminjaman(id_peminjaman,id_alat,jumlah) VALUES(?,?,?)")->execute([$pid, $alatId, $jumlah]);
        $pdo->commit();
        log_activity($pdo, 'Mengajukan peminjaman ' . $kode);
        go('index.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = 'Pengajuan gagal. Periksa alat, stok, dan tanggal.';
    }
}
$pageTitle = 'Ajukan Peminjaman';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Ajukan Peminjaman</h1>
<div class="card"><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Alat</label><select name="id_alat" required>
            <option value="">Pilih alat</option><?php foreach ($tools as $t): ?><option value="<?= $t['id'] ?>" <?= $selectedAlat === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['nama_alat']) ?> (tersedia <?= $t['jumlah_tersedia'] ?>)</option><?php endforeach; ?>
        </select>
        <label>Jumlah</label><input type="number" min="1" name="jumlah" required>
        <label>Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" min="<?= date('Y-m-d') ?>" required>
        <label>Rencana Kembali</label><input type="date" name="tanggal_kembali" min="<?= date('Y-m-d') ?>" required>
        <label>Keperluan</label><textarea name="keperluan" required></textarea>
        <button>Kirim Pengajuan</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>