<?php
require_once __DIR__ . '/../../config/database.php';
require_role(['admin']);
$rows = $pdo->query("SELECT id,nama,username,email,role,status,created_at FROM users ORDER BY id DESC")->fetchAll();
$pageTitle = 'Data User';
require __DIR__ . '/../../includes/header.php'; ?>
<h1>Data User</h1>
<p><a class="btn" href="tambah.php">+ Tambah User</a></p>
<div class="card">
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($rows as $i => $r): ?><tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['username']) ?></td>
                <td><?= e($r['role']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td class="actions"><a class="btn" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
                    <form method="post" action="hapus.php" onsubmit="return confirm('Hapus user ini?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn-danger">Hapus</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</div><?php require __DIR__ . '/../../includes/footer.php'; ?>