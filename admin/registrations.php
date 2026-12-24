<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$rows = $pdo->query("SELECT r.registered_at,r.status,u.name,u.email,e.title
    FROM registrations r JOIN users u ON u.id=r.user_id JOIN events e ON e.id=r.event_id
    ORDER BY r.registered_at DESC")->fetchAll();
$pageTitle = 'Danh sách đăng ký';
require __DIR__ . '/../includes/header.php';
?>
<h1>Danh sách đăng ký</h1>
<div class="table-wrap"><table>
<thead><tr><th>Người đăng ký</th><th>Email</th><th>Sự kiện</th><th>Ngày đăng ký</th><th>Trạng thái</th></tr></thead>
<tbody><?php foreach ($rows as $row): ?><tr>
<td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['title']) ?></td>
<td><?= date('d/m/Y H:i', strtotime($row['registered_at'])) ?></td><td><?= e($row['status']) ?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
