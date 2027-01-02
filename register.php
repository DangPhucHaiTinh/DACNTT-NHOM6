<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('/');
$errors = [];
$name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || mb_strlen($name) > 120) $errors[] = 'Họ tên không hợp lệ.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if (strlen($password) < 8) $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự.';
    if ($password !== $confirm) $errors[] = 'Mật khẩu xác nhận không khớp.';
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'Email này đã được sử dụng.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'user')");
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        flash('success','Đăng ký thành công. Vui lòng đăng nhập.');
        redirect('/DACNTT-NHOM6-main/login.php');
    }
}
$pageTitle = 'Đăng ký';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
<h1>Tạo tài khoản</h1>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Họ và tên</label><input name="name" maxlength="120" required value="<?= e($name) ?>">
<label>Email</label><input type="email" name="email" required value="<?= e($email) ?>">
<label>Mật khẩu (tối thiểu 8 ký tự)</label><input type="password" name="password" minlength="8" required>
<label>Nhập lại mật khẩu</label><input type="password" name="confirm_password" minlength="8" required>
<button class="btn btn-primary btn-block">Đăng ký</button>
</form>
<p>Đã có tài khoản? <a href="/DACNTT-NHOM6-main/login.php">Đăng nhập</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
