<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$rows = $pdo->query("SELECT l.*,u.nama,u.username,u.role FROM log_aktivitas l JOIN users u ON u.id=l.id_user ORDER BY l.waktu DESC LIMIT 300")->fetchAll();
$pageTitle = 'Log Aktivitas';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Log Aktivitas</h1>
<div class="card">
    <table>
        <tr>
            <th>Waktu</th>
            <th>Pengguna</th>
            <th>Role</th>
            <th>Aktivitas</th>
        </tr><?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['waktu']) ?></td>
                <td><?= e($r['nama']) ?> (<?= e($r['username']) ?>)</td>
                <td><span class="badge badge-<?= e($r['role']) ?>"><?= e($r['role']) ?></span></td>
                <td><?= e($r['aktivitas']) ?></td>
            </tr><?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>