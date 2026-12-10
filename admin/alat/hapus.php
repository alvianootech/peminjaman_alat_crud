<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
try {
    $q = $pdo->prepare("SELECT a.gambar,a.nama_alat,a.kode_alat,k.nama_kategori FROM alat a LEFT JOIN kategori k ON k.id=a.id_kategori WHERE a.id=?");
    $q->execute([$id]);
    $alat = $q->fetch();
    $pdo->prepare("DELETE FROM alat WHERE id=?")->execute([$id]);
    if ($alat) delete_alat_image($alat['gambar'] ?? null);
    if ($alat) {
        log_activity($pdo, 'Menghapus alat "' . $alat['nama_alat'] . '" (kode ' . $alat['kode_alat'] . ') dari kategori "' . ($alat['nama_kategori'] ?? 'Tidak diketahui') . '"');
    }
} catch (Throwable $e) {
    $_SESSION['flash'] = 'Alat sudah digunakan dalam transaksi dan tidak dapat dihapus.';
}
go('index.php');
