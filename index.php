<?php
require_once __DIR__ . '/config/database.php';
require_login();
$role = $_SESSION['user']['role'];
if ($role === 'admin') go('/admin/dashboard.php');
if ($role === 'petugas') go('/petugas/dashboard.php');
go('/peminjam/dashboard.php');
