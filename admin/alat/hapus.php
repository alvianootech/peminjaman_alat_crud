<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
try {
    $pdo->prepare("DELETE FROM alat WHERE id=?")->execute([$id]);
    log_activity($pdo, 'Menghapus alat ID ' . $id);
} catch (Throwable $e) {
    $_SESSION['flash'] = 'Alat sudah digunakan dalam transaksi dan tidak dapat dihapus.';
}
go('index.php');
