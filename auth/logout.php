<?php
require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['user'])) {
    log_activity($pdo, 'Logout dari aplikasi');
}
$_SESSION = [];
session_destroy();
go('/auth/login.php');
