<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT) ?: 0;
    $status = ($_POST['status'] ?? '') === 'cancelled' ? 'cancelled' : 'registered';
    $stmt = $pdo->prepare('UPDATE registrations SET status=? WHERE id=?');
    $stmt->execute([$status,$id]);
    flash('success','Đã cập nhật trạng thái đăng ký.');
    redirect('/DACNTT-NHOM6-main/admin/registrations.php');
}
$rows = $pdo->query("SELECT r.id,r.registered_at,r.status,u.name,u.email,e.title
    FROM registrations r JOIN users u ON u.id=r.user_id JOIN events e ON e.id=r.event_id
    ORDER BY r.registered_at DESC")->fetchAll();
$pageTitle = 'Danh sách đăng ký';
require __DIR__ . '/includes/header.php';
?>
<h1>Danh sách đăng ký</h1>
<div class="table-wrap"><table><thead><tr><th>Người đăng ký</th><th>Email</th><th>Sự kiện</th><th>Ngày đăng ký</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr>
<td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['title']) ?></td>
<td><?= date('d/m/Y H:i', strtotime($row['registered_at'])) ?></td><td><?= e($row['status']) ?></td><td>
<form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<?php if($row['status']==='registered'): ?><button class="btn btn-small btn-outline" name="status" value="cancelled" onclick="return confirm('Hủy lượt đăng ký này?')">Hủy đăng ký</button><?php else: ?><button class="btn btn-small btn-primary" name="status" value="registered">Khôi phục</button><?php endif; ?>
</form></td></tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
