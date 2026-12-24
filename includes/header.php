<?php
$pageTitle = $pageTitle ?? 'Event Management';
$user = current_user();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Event Management</title>
    <link rel="stylesheet" href="/EventManagement-Starter/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/EventManagement-Starter/">Event<span>ly</span></a>
        <nav>
            <a href="/EventManagement-Starter/">Sự kiện</a>
            <?php if ($user): ?>
                <a href="/EventManagement-Starter/my-events.php">Sự kiện của tôi</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="/EventManagement-Starter/admin/index.php">Quản trị</a>
                <?php endif; ?>
                <span class="nav-user"><?= e($user['name']) ?></span>
                <a class="btn btn-outline btn-small" href="/EventManagement-Starter/logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="/EventManagement-Starter/login.php">Đăng nhập</a>
                <a class="btn btn-primary btn-small" href="/EventManagement-Starter/register.php">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
<?php if ($message = flash('success')): ?>
    <div class="alert success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($message = flash('error')): ?>
    <div class="alert error"><?= e($message) ?></div>
<?php endif; ?>
