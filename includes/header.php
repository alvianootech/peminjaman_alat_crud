<?php
require_once __DIR__ . '/../config/database.php';
require_login();
$user = $_SESSION['user'];
$pageTitle = $pageTitle ?? 'Aplikasi Peminjaman Alat';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="/peminjaman_alat/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="/peminjaman_alat/">Peminjaman Alat</a>
  <div><?= e($user['nama']) ?> · <?= e(ucfirst($user['role'])) ?> |
    <a href="/peminjaman_alat/auth/logout.php">Logout</a>
  </div>
</header>
<div class="layout">
<aside class="sidebar">
  <a href="/peminjaman_alat/">Dashboard</a>
  <?php if ($user['role'] === 'admin'): ?>
    <a href="/peminjaman_alat/admin/users/index.php">Data User</a>
    <a href="/peminjaman_alat/admin/kategori/index.php">Kategori</a>
    <a href="/peminjaman_alat/admin/alat/index.php">Data Alat</a>
    <a href="/peminjaman_alat/admin/log/index.php">Log Aktivitas</a>
  <?php elseif ($user['role'] === 'petugas'): ?>
    <a href="/peminjaman_alat/petugas/peminjaman/index.php">Peminjaman</a>
    <a href="/peminjaman_alat/petugas/pengembalian/index.php">Pengembalian</a>
    <a href="/peminjaman_alat/petugas/laporan/index.php">Laporan</a>
  <?php else: ?>
    <a href="/peminjaman_alat/peminjam/alat.php">Daftar Alat</a>
    <a href="/peminjaman_alat/peminjam/peminjaman/index.php">Peminjaman Saya</a>
    <a href="/peminjaman_alat/peminjam/pengembalian/index.php">Pengembalian</a>
  <?php endif; ?>
</aside>
<main class="content">
