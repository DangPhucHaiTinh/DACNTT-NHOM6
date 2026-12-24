<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare("UPDATE events SET status='cancelled' WHERE id=?");
    $stmt->execute([$id ?: 0]);
    flash('success', 'Đã chuyển sự kiện sang trạng thái hủy.');
    redirect('/EventManagement-Starter/admin/events.php');
}

$events = $pdo->query("SELECT e.id,e.title,e.start_at,e.status,c.name AS category_name
    FROM events e LEFT JOIN categories c ON c.id=e.category_id ORDER BY e.created_at DESC")->fetchAll();
$pageTitle = 'Quản lý sự kiện';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading">
    <div><p class="eyebrow">ADMIN</p><h1>Quản lý sự kiện</h1></div>
    <a class="btn btn-primary" href="/EventManagement-Starter/admin/event-form.php">+ Thêm sự kiện</a>
</div>
<div class="table-wrap"><table>
<thead><tr><th>Tên sự kiện</th><th>Danh mục</th><th>Ngày tổ chức</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody>
<?php foreach ($events as $event): ?>
<tr>
    <td><?= e($event['title']) ?></td><td><?= e($event['category_name'] ?? '-') ?></td>
    <td><?= date('d/m/Y H:i', strtotime($event['start_at'])) ?></td><td><?= e($event['status']) ?></td>
    <td class="actions"><a href="/EventManagement-Starter/admin/event-form.php?id=<?= (int)$event['id'] ?>">Sửa</a>
    <form method="post" onsubmit="return confirm('Chuyển sự kiện sang trạng thái hủy?')">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
        <button class="link-button" type="submit">Hủy</button>
    </form></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
