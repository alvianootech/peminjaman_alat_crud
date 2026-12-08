<?php
require_once __DIR__ . '/config/database.php';
if (empty($_SESSION['user'])) go('/peminjaman_alat/auth/login.php');
$role = $_SESSION['user']['role'];
if ($role === 'admin') go('/peminjaman_alat/admin/dashboard.php');
if ($role === 'petugas') go('/peminjaman_alat/petugas/dashboard.php');
go('/peminjaman_alat/peminjam/dashboard.php');
