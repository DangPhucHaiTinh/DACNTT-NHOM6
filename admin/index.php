<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$totalEvents = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalRegistrations = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='registered'")->fetchColumn();

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<p class="eyebrow">ADMINISTRATION</p><h1>Dashboard</h1>
<div class="stats-grid">
    <div class="stat-card"><span>Tổng sự kiện</span><strong><?= $totalEvents ?></strong></div>
    <div class="stat-card"><span>Người dùng</span><strong><?= $totalUsers ?></strong></div>
    <div class="stat-card"><span>Lượt đăng ký</span><strong><?= $totalRegistrations ?></strong></div>
</div>
<div class="admin-actions">
    <a class="btn btn-primary" href="/EventManagement-Starter/admin/events.php">Quản lý sự kiện</a>
    <a class="btn btn-outline" href="/EventManagement-Starter/admin/registrations.php">Danh sách đăng ký</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
