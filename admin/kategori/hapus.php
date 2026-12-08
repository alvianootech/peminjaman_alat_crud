<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
try {
    $pdo->prepare("DELETE FROM kategori WHERE id=?")->execute([$id]);
    log_activity($pdo, 'Menghapus kategori ID ' . $id);
} catch (Throwable $e) {
    $_SESSION['flash'] = 'Kategori masih digunakan oleh data alat.';
}
go('index.php');
