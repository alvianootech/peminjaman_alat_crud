<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
try {
    $qKat = $pdo->prepare("SELECT nama_kategori,gambar FROM kategori WHERE id=?");
    $qKat->execute([$id]);
    $kat = $qKat->fetch();
    $namaKat = $kat ? $kat['nama_kategori'] : ('ID ' . $id);
    $pdo->prepare("DELETE FROM kategori WHERE id=?")->execute([$id]);
    if ($kat && !empty($kat['gambar'])) delete_kategori_image($kat['gambar']);
    log_activity($pdo, 'Menghapus kategori: ' . $namaKat);
} catch (Throwable $e) {
    $_SESSION['flash'] = 'Kategori masih digunakan oleh data alat.';
}
go('index.php');
