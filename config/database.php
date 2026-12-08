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
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa config/database.php dan pastikan MySQL aktif.');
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

function log_activity(PDO $pdo, string $activity): void
{
    if (!empty($_SESSION['user']['id'])) {
        $q = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (?, ?)");
        $q->execute([$_SESSION['user']['id'], $activity]);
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
