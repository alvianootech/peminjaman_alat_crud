<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
if ($id && $id !== (int)$_SESSION['user']['id']) {
    try {
        $q = $pdo->prepare("DELETE FROM users WHERE id=?");
        $q->execute([$id]);
        log_activity($pdo, 'Menghapus user ID ' . $id);
    } catch (Throwable $e) {
        $_SESSION['flash'] = 'User tidak dapat dihapus karena sudah memiliki riwayat transaksi.';
    }
}
go('index.php');
