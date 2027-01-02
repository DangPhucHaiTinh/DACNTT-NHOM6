<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT) ?: 0;
    $action = $_POST['action'] ?? '';
    if ($id === (int)current_user()['id']) {
        flash('error','Không thể tự thay đổi quyền của tài khoản đang đăng nhập.');
    } elseif ($action === 'make_admin' || $action === 'make_user') {
        $role = $action === 'make_admin' ? 'admin' : 'user';
        $stmt = $pdo->prepare('UPDATE users SET role=? WHERE id=?');
        $stmt->execute([$role,$id]);
        flash('success','Đã cập nhật quyền người dùng.');
    }
    redirect('/DACNTT-NHOM6-main/admin/users.php');
}
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT id,name,email,role,created_at FROM users';
$params = [];
if ($q !== '') { $sql .= ' WHERE name LIKE ? OR email LIKE ?'; $params = ["%$q%","%$q%"]; }
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $users = $stmt->fetchAll();
$pageTitle = 'Quản lý người dùng';
require __DIR__ . '/includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">ADMIN</p><h1>Quản lý người dùng</h1></div></div>
<form class="filter-bar" method="get"><input name="q" placeholder="Tìm tên hoặc email" value="<?= e($q) ?>"><button class="btn btn-primary">Tìm kiếm</button></form>
<div class="table-wrap"><table><thead><tr><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= date('d/m/Y',strtotime($u['created_at'])) ?></td><td>
<?php if ((int)$u['id'] !== (int)current_user()['id']): ?>
<form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<?php if($u['role']==='user'): ?><button class="btn btn-small btn-primary" name="action" value="make_admin" onclick="return confirm('Cấp quyền Admin cho tài khoản này?')">Cấp Admin</button><?php else: ?><button class="btn btn-small btn-outline" name="action" value="make_user" onclick="return confirm('Hạ quyền tài khoản này xuống User?')">Hạ quyền</button><?php endif; ?></form>
<?php else: ?><span class="muted">Tài khoản hiện tại</span><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
