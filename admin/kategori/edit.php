<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$id = (int)($_GET['id'] ?? 0);
$edit = $id > 0;
$data = ['nama_kategori' => '', 'deskripsi' => ''];
$error = '';
if ($edit) {
    $q = $pdo->prepare("SELECT * FROM kategori WHERE id=?");
    $q->execute([$id]);
    $data = $q->fetch() ?: exit('Kategori tidak ditemukan');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if ($edit) {
            $pdo->prepare("UPDATE kategori SET nama_kategori=?,deskripsi=? WHERE id=?")->execute([trim($_POST['nama_kategori']), $_POST['deskripsi'], $id]);
        } else {
            $pdo->prepare("INSERT INTO kategori(nama_kategori,deskripsi) VALUES(?,?)")->execute([trim($_POST['nama_kategori']), $_POST['deskripsi']]);
        }
        log_activity($pdo, ($edit ? 'Mengubah kategori: ' . $_POST['nama_kategori'] : 'Menambah kategori: ' . $_POST['nama_kategori']));
        go('index.php');
    } catch (Throwable $e) {
        $error = 'Gagal menyimpan kategori.';
    }
}
$pageTitle = $edit ? 'Edit Kategori' : 'Tambah Kategori';
require __DIR__ . '/../../includes/header.php'; ?>
<h1><?= e($pageTitle) ?></h1>
<div class="card"><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Nama Kategori</label><input name="nama_kategori" required value="<?= e($data['nama_kategori']) ?>">
        <label>Deskripsi</label><textarea name="deskripsi"><?= e($data['deskripsi']) ?></textarea>
        <div class="form-actions"><button>Simpan</button> <a class="btn btn-muted" href="index.php">Kembali</a></div>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>