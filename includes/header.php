<?php
require_once __DIR__ . '/../config/database.php';
require_login();
$user = $_SESSION['user'];
$pageTitle = $pageTitle ?? 'Aplikasi Peminjaman Alat';
$currentPath = $_SERVER['REQUEST_URI'];
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>

<body>
  <header class="topbar">
    <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
    <a class="brand" href="<?= BASE ?>/">Peminjaman Alat</a>
    <div class="user-area">
      <div class="user-info">
        <span><?= e($user['nama']) ?></span>
        <span class="user-badge"><?= e(ucfirst($user['role'])) ?></span>
      </div>
      <a href="<?= BASE ?>/auth/logout.php" class="logout-btn">Logout</a>
    </div>
  </header>
  <div class="layout">
    <aside class="sidebar">
      <a href="<?= BASE ?>/" class="<?= $currentPath === BASE . '/' || $currentPath === BASE . '/index.php' ? 'active' : '' ?>">Dashboard</a>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="<?= BASE ?>/admin/users/index.php" class="<?= strpos($currentPath, '/admin/users/') !== false ? 'active' : '' ?>">Data User</a>
        <a href="<?= BASE ?>/admin/kategori/index.php" class="<?= strpos($currentPath, '/admin/kategori/') !== false ? 'active' : '' ?>">Kategori</a>
        <a href="<?= BASE ?>/admin/alat/index.php" class="<?= strpos($currentPath, '/admin/alat/') !== false ? 'active' : '' ?>">Data Alat</a>
        <a href="<?= BASE ?>/admin/log/index.php" class="<?= strpos($currentPath, '/admin/log/') !== false ? 'active' : '' ?>">Log Aktivitas</a>
      <?php elseif ($user['role'] === 'petugas'): ?>
        <a href="<?= BASE ?>/petugas/peminjaman/index.php" class="<?= strpos($currentPath, '/petugas/peminjaman/') !== false ? 'active' : '' ?>">Peminjaman</a>
        <a href="<?= BASE ?>/petugas/pengembalian/index.php" class="<?= strpos($currentPath, '/petugas/pengembalian/') !== false ? 'active' : '' ?>">Pengembalian</a>
        <a href="<?= BASE ?>/petugas/laporan/index.php" class="<?= strpos($currentPath, '/petugas/laporan/') !== false ? 'active' : '' ?>">Laporan</a>
      <?php else: ?>
        <a href="<?= BASE ?>/peminjam/alat.php" class="<?= strpos($currentPath, '/peminjam/alat.php') !== false ? 'active' : '' ?>">Daftar Alat</a>
        <a href="<?= BASE ?>/peminjam/peminjaman/index.php" class="<?= strpos($currentPath, '/peminjam/peminjaman/') !== false ? 'active' : '' ?>">Peminjaman Saya</a>
        <a href="<?= BASE ?>/peminjam/pengembalian/index.php" class="<?= strpos($currentPath, '/peminjam/pengembalian/') !== false ? 'active' : '' ?>">Pengembalian</a>
      <?php endif; ?>
    </aside>
    <main class="content">