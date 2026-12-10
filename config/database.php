<?php

declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE', '/peminjaman_alat_crud');

$host = 'localhost';
$db   = 'db_peminjaman_alat';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    // Auto check and add status column safely for peminjaman & pengembalian
    $chk = $pdo->query("SHOW COLUMNS FROM peminjaman LIKE 'status'")->fetch();
    if (!$chk) {
        $pdo->exec("ALTER TABLE peminjaman ADD COLUMN status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu'");
    }
    $chk2 = $pdo->query("SHOW COLUMNS FROM pengembalian LIKE 'status'")->fetch();
    if (!$chk2) {
        $pdo->exec("ALTER TABLE pengembalian ADD COLUMN status ENUM('menunggu','diterima') NOT NULL DEFAULT 'menunggu'");
    }
    $chk3 = $pdo->query("SHOW COLUMNS FROM alat LIKE 'gambar'")->fetch();
    if (!$chk3) {
        $pdo->exec("ALTER TABLE alat ADD COLUMN gambar VARCHAR(255) NULL AFTER deskripsi");
    }
    $chk4 = $pdo->query("SHOW COLUMNS FROM kategori LIKE 'gambar'")->fetch();
    if (!$chk4) {
        $pdo->exec("ALTER TABLE kategori ADD COLUMN gambar VARCHAR(255) NULL AFTER deskripsi");
    }
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa config/database.php dan pastikan MySQL aktif.');
}

function upload_alat_image(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gambar gagal diunggah.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    $imageInfo = @getimagesize($file['tmp_name'] ?? '');
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mime = $imageInfo['mime'] ?? '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    $directory = __DIR__ . '/../assets/uploads/alat';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Gambar gagal disimpan.');
    }
    return 'assets/uploads/alat/' . $filename;
}

function delete_alat_image(?string $image): void
{
    if (!$image) return;
    $basename = basename(str_replace('\\', '/', $image));
    $path = __DIR__ . '/../assets/uploads/alat/' . $basename;
    if (is_file($path)) {
        unlink($path);
    }
}

function upload_kategori_image(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gambar kategori gagal diunggah.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar kategori maksimal 2 MB.');
    }

    $imageInfo = @getimagesize($file['tmp_name'] ?? '');
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mime = $imageInfo['mime'] ?? '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar kategori harus JPG, PNG, atau WEBP.');
    }

    $directory = __DIR__ . '/../assets/uploads/kategori';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder upload kategori tidak dapat dibuat.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Gambar kategori gagal disimpan.');
    }
    return 'assets/uploads/kategori/' . $filename;
}

function delete_kategori_image(?string $image): void
{
    if (!$image) return;
    $basename = basename(str_replace('\\', '/', $image));
    $path = __DIR__ . '/../assets/uploads/kategori/' . $basename;
    if (is_file($path)) {
        unlink($path);
    }
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function go(string $path): never
{
    if ($path !== '' && $path[0] !== '/') {
        header('Location: ' . $path);
        exit;
    }
    header('Location: ' . BASE . $path);
    exit;
}

function require_login(): void
{
    if (empty($_SESSION['user'])) go('/auth/login.php');
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        exit('403 - Kamu tidak memiliki hak akses.');
    }
}

function log_activity(PDO $pdo, string $activity, int $user_id = 0): void
{
    $id = $user_id ?: ($_SESSION['user']['id'] ?? 0);
    if ($id > 0) {
        $q = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (?, ?)");
        $q->execute([$id, $activity]);
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Token form tidak valid. Muat ulang halaman.');
        }
    }
}
