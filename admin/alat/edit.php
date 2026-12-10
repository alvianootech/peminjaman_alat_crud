<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$id = (int)($_GET['id'] ?? 0);
$edit = $id > 0;
$error = '';
$data = ['kode_alat' => '', 'nama_alat' => '', 'id_kategori' => '', 'merk' => '', 'kondisi' => 'baik', 'jumlah_total' => 0, 'jumlah_tersedia' => 0, 'lokasi' => '', 'deskripsi' => '', 'gambar' => ''];
$gambarBaru = '';
if ($edit) {
    $q = $pdo->prepare("SELECT * FROM alat WHERE id=?");
    $q->execute([$id]);
    $data = $q->fetch() ?: exit('Alat tidak ditemukan');
}
$dataLama = $data;
$cats = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$namaKategori = array_column($cats, 'nama_kategori', 'id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = array_merge($data, $_POST);
    try {
        $total = max(0, (int)$_POST['jumlah_total']);
        $available = max(0, (int)$_POST['jumlah_tersedia']);
        if ($available > $total) throw new Exception();
        $gambarBaru = upload_alat_image($_FILES['gambar'] ?? []);
        $gambar = $gambarBaru ?: ($data['gambar'] ?? '');
        $vals = [trim($_POST['kode_alat']), trim($_POST['nama_alat']), (int)$_POST['id_kategori'], $_POST['merk'], $_POST['kondisi'], $total, $available, $_POST['lokasi'], $_POST['deskripsi'], $gambar];
        if ($edit) {
            $vals[] = $id;
            $pdo->prepare("UPDATE alat SET kode_alat=?,nama_alat=?,id_kategori=?,merk=?,kondisi=?,jumlah_total=?,jumlah_tersedia=?,lokasi=?,deskripsi=?,gambar=? WHERE id=?")->execute($vals);
            if ($gambarBaru && !empty($data['gambar'])) delete_alat_image($data['gambar']);
            $changes = [];
            $fields = [
                'kode_alat' => 'kode alat',
                'nama_alat' => 'nama alat',
                'merk' => 'merk',
                'kondisi' => 'kondisi',
                'jumlah_total' => 'jumlah total',
                'jumlah_tersedia' => 'jumlah tersedia',
                'lokasi' => 'lokasi',
                'deskripsi' => 'deskripsi',
            ];
            foreach ($fields as $field => $label) {
                $oldValue = (string)($dataLama[$field] ?? '');
                $newValue = (string)($_POST[$field] ?? '');
                if ($oldValue !== $newValue) {
                    $changes[] = $label . ' "' . $oldValue . '" menjadi "' . $newValue . '"';
                }
            }
            $oldCategory = (int)$dataLama['id_kategori'];
            $newCategory = (int)$_POST['id_kategori'];
            if ($oldCategory !== $newCategory) {
                $changes[] = 'kategori "' . ($namaKategori[$oldCategory] ?? 'Tidak diketahui') . '" menjadi "' . ($namaKategori[$newCategory] ?? 'Tidak diketahui') . '"';
            }
            if ($gambarBaru) {
                $changes[] = 'gambar diganti';
            }
            $activity = $changes
                ? 'Mengubah alat "' . $dataLama['nama_alat'] . '": ' . implode(', ', $changes)
                : 'Menyimpan alat "' . $dataLama['nama_alat'] . '" tanpa perubahan';
        } else {
            $pdo->prepare("INSERT INTO alat(kode_alat,nama_alat,id_kategori,merk,kondisi,jumlah_total,jumlah_tersedia,lokasi,deskripsi,gambar) VALUES(?,?,?,?,?,?,?,?,?,?)")->execute($vals);
            $activity = 'Menambahkan alat "' . trim($_POST['nama_alat']) . '" (kode ' . trim($_POST['kode_alat']) . ') ke kategori "' . ($namaKategori[(int)$_POST['id_kategori']] ?? 'Tidak diketahui') . '"';
        }
        log_activity($pdo, $activity);
        go('index.php');
    } catch (Throwable $e) {
        if ($gambarBaru) delete_alat_image($gambarBaru);
        $error = ($e instanceof RuntimeException && !($e instanceof PDOException)) ? $e->getMessage() : 'Gagal menyimpan. Periksa kode alat, kategori, dan jumlah stok.';
    }
}
$pageTitle = $edit ? 'Edit Alat' : 'Tambah Alat';
require __DIR__ . '/../../includes/header.php'; ?>
<h1><?= e($pageTitle) ?></h1>
<div class="card"><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <?php if (!empty($data['gambar'])): ?>
            <label>Gambar Saat Ini</label><img class="alat-preview" src="<?= BASE ?>/<?= e($data['gambar']) ?>" alt="<?= e($data['nama_alat']) ?>">
        <?php endif; ?>
        <label>Ganti Gambar</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        <label>Kode Alat</label><input name="kode_alat" required value="<?= e($data['kode_alat']) ?>">
        <label>Nama Alat</label><input name="nama_alat" required value="<?= e($data['nama_alat']) ?>">
        <label>Kategori</label><select name="id_kategori" required>
            <option value="">Pilih kategori</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $data['id_kategori'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?>
        </select>
        <label>Merk</label><input name="merk" value="<?= e($data['merk']) ?>">
        <label>Kondisi</label><select name="kondisi"><?php foreach (['baik', 'rusak'] as $v): ?><option <?= $data['kondisi'] === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
        <label>Jumlah Total</label><input type="number" min="0" name="jumlah_total" required value="<?= e($data['jumlah_total']) ?>">
        <label>Jumlah Tersedia</label><input type="number" min="0" name="jumlah_tersedia" required value="<?= e($data['jumlah_tersedia']) ?>">
        <label>Lokasi</label><input name="lokasi" value="<?= e($data['lokasi']) ?>">
        <label>Deskripsi</label><textarea name="deskripsi"><?= e($data['deskripsi']) ?></textarea>
        <div class="form-actions"><button>Simpan</button> <a class="btn btn-muted" href="index.php">Kembali</a></div>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>