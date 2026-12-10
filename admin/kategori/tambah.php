<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$id = 0;
$edit = false;
$data = ['nama_kategori' => '', 'deskripsi' => '', 'gambar' => ''];
$error = '';
$gambarBaru = '';
if ($edit) {
    $q = $pdo->prepare("SELECT * FROM kategori WHERE id=?");
    $q->execute([$id]);
    $data = $q->fetch() ?: exit('Kategori tidak ditemukan');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $gambarBaru = upload_kategori_image($_FILES['gambar'] ?? []);
        if ($edit) {
            $gambar = $gambarBaru ?: ($data['gambar'] ?? '');
            $pdo->prepare("UPDATE kategori SET nama_kategori=?,deskripsi=?,gambar=? WHERE id=?")->execute([trim($_POST['nama_kategori']), $_POST['deskripsi'], $gambar, $id]);
            $activity = 'Mengubah kategori "' . $data['nama_kategori'] . '" menjadi "' . trim($_POST['nama_kategori']) . '"' . ($gambarBaru ? ' dan mengganti gambar' : '');
        } else {
            $namaBaru = trim($_POST['nama_kategori']);
            $pdo->prepare("INSERT INTO kategori(nama_kategori,deskripsi,gambar) VALUES(?,?,?)")->execute([$namaBaru, $_POST['deskripsi'], $gambarBaru]);
            $activity = 'Menambahkan kategori "' . $namaBaru . '"' . ($gambarBaru ? ' beserta gambar' : '');
        }
        log_activity($pdo, $activity);
        go('index.php');
    } catch (Throwable $e) {
        if ($gambarBaru) delete_kategori_image($gambarBaru);
        $error = $e instanceof RuntimeException ? $e->getMessage() : 'Gagal menyimpan kategori.';
    }
}
$pageTitle = $edit ? 'Edit Kategori' : 'Tambah Kategori';
require __DIR__ . '/../../includes/header.php'; ?>
<h1><?= e($pageTitle) ?></h1>
<div class="card"><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Gambar Kategori</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        <label>Nama Kategori</label><input name="nama_kategori" required value="<?= e($data['nama_kategori']) ?>">
        <label>Deskripsi</label><textarea name="deskripsi"><?= e($data['deskripsi']) ?></textarea>
        <div class="form-actions"><button>Simpan</button> <a class="btn btn-muted" href="index.php">Kembali</a></div>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>