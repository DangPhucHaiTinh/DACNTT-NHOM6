<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect(current_user()['role'] === 'admin' ? '/DACNTT-NHOM6-main/admin/index.php' : '/DACNTT-NHOM6-main/');

$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $errors[] = 'Vui lòng nhập email hợp lệ và mật khẩu.';
    } else {
        $stmt = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            unset($user['password']);
            $_SESSION['user'] = $user;
            flash('success', 'Đăng nhập thành công.');
            redirect($user['role'] === 'admin' ? '/DACNTT-NHOM6-main/admin/index.php' : '/DACNTT-NHOM6-main/');
        }
        $errors[] = 'Email hoặc mật khẩu không chính xác.';
    }
}
$pageTitle = 'Đăng nhập';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
<h1>Đăng nhập</h1>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email</label><input type="email" name="email" required autocomplete="username" value="<?= e($email) ?>">
<label>Mật khẩu</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn btn-primary btn-block" type="submit">Đăng nhập</button>
</form>
<p>Chưa có tài khoản? <a href="/DACNTT-NHOM6-main/register.php">Đăng ký</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
