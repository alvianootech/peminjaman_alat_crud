<?php

// Mulai session (penyimpanan data login di browser) kalau belum aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// BASE = awalan URL. Isi '/peminjaman_alat_crud' jika pakai localhost dengan subfolder.
// Ubah jadi '' (kosong) jika pakai vhost (peminjaman-alat.test) atau php -S.
define('BASE', '/peminjaman_alat_crud');

// --- Koneksi database ---
$host = 'localhost';
$db   = 'db_peminjaman_alat';
$user = 'root';
$pass = '';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);      // tampilkan error sebagai exception
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // hasil query jadi array asosiatif
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // Pastikan kolom yang dibutuhkan ada (aman dijalankan berulang).
    $cek = $pdo->query("SHOW COLUMNS FROM peminjaman LIKE 'status'")->fetch();
    if (!$cek) {
        $pdo->exec("ALTER TABLE peminjaman ADD COLUMN status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu'");
    }

    $cek = $pdo->query("SHOW COLUMNS FROM pengembalian LIKE 'status'")->fetch();
    if (!$cek) {
        $pdo->exec("ALTER TABLE pengembalian ADD COLUMN status ENUM('menunggu','diterima') NOT NULL DEFAULT 'menunggu'");
    }

    $cek = $pdo->query("SHOW COLUMNS FROM alat LIKE 'gambar'")->fetch();
    if (!$cek) {
        $pdo->exec("ALTER TABLE alat ADD COLUMN gambar VARCHAR(255) NULL AFTER deskripsi");
    }

    $cek = $pdo->query("SHOW COLUMNS FROM kategori LIKE 'gambar'")->fetch();
    if (!$cek) {
        $pdo->exec("ALTER TABLE kategori ADD COLUMN gambar VARCHAR(255) NULL AFTER deskripsi");
    }
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa config/database.php dan pastikan MySQL aktif.');
}

// Bantu upload gambar alat → kembalikan nama filenya (atau '' kalau tidak upload).
function upload_alat_image(array $file): string
{
    // Jika tidak ada file yang diupload.
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    // Cek error upload.
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gambar gagal diunggah.');
    }
    // Maksimal ukuran file: 2 MB.
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    // Pastikan tipe file benar (JPG/PNG/WEBP).
    $info = @getimagesize($file['tmp_name'] ?? '');
    $tipeValid = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = $info['mime'] ?? '';
    if (!isset($tipeValid[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    // Simpan file ke folder assets/uploads/alat.
    $folder = __DIR__ . '/../assets/uploads/alat';
    if (!is_dir($folder) && !mkdir($folder, 0775, true) && !is_dir($folder)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeValid[$mime];
    if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $namaFile)) {
        throw new RuntimeException('Gambar gagal disimpan.');
    }
    return 'assets/uploads/alat/' . $namaFile;
}

// Hapus file gambar alat lama.
function delete_alat_image(?string $image): void
{
    if (!$image) return;
    $nama = basename(str_replace('\\', '/', $image));
    $path = __DIR__ . '/../assets/uploads/alat/' . $nama;
    if (is_file($path)) {
        unlink($path);
    }
}

// Sama seperti upload_alat_image, tapi untuk kategori.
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

    $info = @getimagesize($file['tmp_name'] ?? '');
    $tipeValid = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = $info['mime'] ?? '';
    if (!isset($tipeValid[$mime])) {
        throw new RuntimeException('Format gambar kategori harus JPG, PNG, atau WEBP.');
    }

    $folder = __DIR__ . '/../assets/uploads/kategori';
    if (!is_dir($folder) && !mkdir($folder, 0775, true) && !is_dir($folder)) {
        throw new RuntimeException('Folder upload kategori tidak dapat dibuat.');
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeValid[$mime];
    if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $namaFile)) {
        throw new RuntimeException('Gambar kategori gagal disimpan.');
    }
    return 'assets/uploads/kategori/' . $namaFile;
}

// Hapus file gambar kategori lama.
function delete_kategori_image(?string $image): void
{
    if (!$image) return;
    $nama = basename(str_replace('\\', '/', $image));
    $path = __DIR__ . '/../assets/uploads/kategori/' . $nama;
    if (is_file($path)) {
        unlink($path);
    }
}

// Sanitasi output HTML agar tidak ada XSS (script berbahaya).
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Redirect ke halaman lain (bisa relatif atau absolute via BASE).
function go(string $path): never
{
    // Kalau path tidak diawali '/', artinya path mutlak (tanpa BASE).
    if ($path !== '' && $path[0] !== '/') {
        header('Location: ' . $path);
        exit;
    }
    // Kalau path diawali '/', tambahkan BASE.
    header('Location: ' . BASE . $path);
    exit;
}

// Paksa login: kalau belum login, redirect ke halaman login.
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        go('/auth/login.php');
    }
}

// Paksa role tertentu: contoh require_role(['admin', 'petugas']).
function require_role(array $roles): void
{
    require_login();
    $roleSekarang = $_SESSION['user']['role'] ?? '';
    if (!in_array($roleSekarang, $roles, true)) {
        http_response_code(403);
        exit('403 - Kamu tidak memiliki hak akses.');
    }
}

// Catat aktivitas user ke log_aktivitas.
function log_activity(PDO $pdo, string $activity, int $user_id = 0): void
{
    // Kalau user_id tidak dikirim, pakai user yang sedang login.
    $id = $user_id > 0 ? $user_id : ($_SESSION['user']['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (?, ?)");
        $stmt->execute([$id, $activity]);
    }
}

// Buat token CSRF untuk anti-forgery.
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Cek token CSRF di form POST.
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
