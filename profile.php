<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$user = current_user();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    if ($name === '' || mb_strlen($name) > 120) $errors[] = 'Họ tên không hợp lệ.';
    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE users SET name=? WHERE id=?');
        $stmt->execute([$name,$user['id']]);
        $_SESSION['user']['name'] = $name;
        flash('success','Đã cập nhật hồ sơ.');
        redirect('/DACNTT-NHOM6-main/profile.php');
    }
}
$pageTitle = 'Thông tin cá nhân';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card"><h1>Thông tin cá nhân</h1>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Họ tên</label><input name="name" maxlength="120" required value="<?= e($user['name']) ?>">
<label>Email</label><input value="<?= e($user['email']) ?>" disabled>
<button class="btn btn-primary">Lưu thay đổi</button></form></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
