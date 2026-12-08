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
  <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE ?>/">Peminjaman Alat</a>
  <div>
    <?= e($user['nama']) ?> · <?= e(ucfirst($user['role'])) ?> |
    <a href="<?= BASE ?>/auth/logout.php">Logout</a>
  </div>
</header>
<div class="layout">
<aside class="sidebar">
  <a href="<?= BASE ?>/">Dashboard</a>
  <?php if ($user['role'] === 'admin'): ?>
    <a href="<?= BASE ?>/admin/users/index.php">Data User</a>
    <a href="<?= BASE ?>/admin/kategori/index.php">Kategori</a>
    <a href="<?= BASE ?>/admin/alat/index.php">Data Alat</a>
    <a href="<?= BASE ?>/admin/log/index.php">Log Aktivitas</a>
  <?php elseif ($user['role'] === 'petugas'): ?>
    <a href="<?= BASE ?>/petugas/peminjaman/index.php">Peminjaman</a>
    <a href="<?= BASE ?>/petugas/pengembalian/index.php">Pengembalian</a>
    <a href="<?= BASE ?>/petugas/laporan/index.php">Laporan</a>
  <?php else: ?>
    <a href="<?= BASE ?>/peminjam/alat.php">Daftar Alat</a>
    <a href="<?= BASE ?>/peminjam/peminjaman/index.php">Peminjaman Saya</a>
    <a href="<?= BASE ?>/peminjam/pengembalian/index.php">Pengembalian</a>
  <?php endif; ?>
</aside>
<main class="content">
