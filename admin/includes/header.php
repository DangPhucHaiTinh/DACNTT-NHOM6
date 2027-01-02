<?php $pageTitle = $pageTitle ?? 'Quản trị Evently'; $user = current_user(); ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Evently Admin</title>
<link rel="stylesheet" href="/DACNTT-NHOM6-main/assets/css/style.css"><link rel="stylesheet" href="/DACNTT-NHOM6-main/assets/css/admin.css"></head>
<body class="admin-layout"><div class="admin-wrapper">
<?php require __DIR__ . '/sidebar.php'; ?><div class="admin-main">
<header class="admin-topbar"><strong><?= e($pageTitle) ?></strong><div>Xin chào, <?= e($user['name'] ?? 'Admin') ?> · <span class="admin-role">Administrator</span></div></header>
<main class="admin-content">
<?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
