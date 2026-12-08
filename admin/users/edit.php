<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$id = (int)($_GET['id'] ?? 0);
$edit = $id > 0;
$error = '';
$data = ['nama' => '', 'username' => '', 'email' => '', 'no_hp' => '', 'alamat' => '', 'role' => 'peminjam', 'status' => 'aktif'];
if ($edit) {
    $q = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $q->execute([$id]);
    $found = $q->fetch();
    if (!$found) exit('User tidak ditemukan');
    $data = $found;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = array_merge($data, $_POST);
    try {
        if ($edit) {
            $sql = "UPDATE users SET nama=?,username=?,email=?,no_hp=?,alamat=?,role=?,status=?" . (!empty($_POST['password']) ? ",password=?" : "") . " WHERE id=?";
            $args = [$_POST['nama'], $_POST['username'], $_POST['email'] ?: null, $_POST['no_hp'] ?: null, $_POST['alamat'] ?: null, $_POST['role'], $_POST['status']];
            if (!empty($_POST['password'])) $args[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $args[] = $id;
            $pdo->prepare($sql)->execute($args);
        } else {
            if (empty($_POST['password'])) throw new Exception('Password wajib diisi.');
            $pdo->prepare("INSERT INTO users(nama,username,password,email,no_hp,alamat,role,status) VALUES(?,?,?,?,?,?,?,?)")
                ->execute([$_POST['nama'], $_POST['username'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['email'] ?: null, $_POST['no_hp'] ?: null, $_POST['alamat'] ?: null, $_POST['role'], $_POST['status']]);
        }
        log_activity($pdo, ($edit ? 'Mengubah' : 'Menambah') . ' data user');
        go('index.php');
    } catch (Throwable $e) {
        $error = 'Gagal menyimpan. Pastikan username belum digunakan.';
    }
}
$pageTitle = $edit ? 'Edit User' : 'Tambah User';
require __DIR__ . '/../../includes/header.php';
?>
<h1><?= e($pageTitle) ?></h1>
<div class="card"><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Nama</label><input name="nama" required value="<?= e($data['nama']) ?>">
        <label>Username</label><input name="username" required value="<?= e($data['username']) ?>">
        <label>Password <?= $edit ? '(kosongkan jika tidak diubah)' : '' ?></label><input type="password" name="password" <?= $edit ? '' : 'required' ?>>
        <label>Email</label><input type="email" name="email" value="<?= e($data['email']) ?>">
        <label>No. HP</label><input name="no_hp" value="<?= e($data['no_hp']) ?>">
        <label>Alamat</label><textarea name="alamat"><?= e($data['alamat']) ?></textarea>
        <label>Role</label><select name="role"><?php foreach (['admin', 'petugas', 'peminjam'] as $v): ?><option value="<?= $v ?>" <?= $data['role'] === $v ? 'selected' : '' ?>><?= ucfirst($v) ?></option><?php endforeach; ?></select>
        <label>Status</label><select name="status">
            <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= $data['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
        <div class="form-actions"><button>Simpan</button> <a class="btn btn-muted" href="index.php">Kembali</a></div>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
