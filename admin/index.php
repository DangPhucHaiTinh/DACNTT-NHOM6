<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$totalEvents = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$publishedEvents = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='published'")->fetchColumn();
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalRegistrations = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='registered'")->fetchColumn();
$upcomingEvents = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='published' AND start_at >= NOW()")->fetchColumn();
$recent = $pdo->query("SELECT e.id,e.title,e.start_at,e.status,COUNT(r.id) AS registrations FROM events e LEFT JOIN registrations r ON r.event_id=e.id AND r.status='registered' GROUP BY e.id ORDER BY e.created_at DESC LIMIT 5")->fetchAll();
$pageTitle = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>
<p class="eyebrow">ADMINISTRATION</p><h1>Dashboard</h1><p class="muted">Tổng quan hoạt động hệ thống Evently.</p>
<div class="admin-stats">
<div class="admin-stat-card"><span>Tổng sự kiện</span><strong><?= $totalEvents ?></strong></div>
<div class="admin-stat-card"><span>Sự kiện đang công khai</span><strong><?= $publishedEvents ?></strong></div>
<div class="admin-stat-card"><span>Người dùng</span><strong><?= $totalUsers ?></strong></div>
<div class="admin-stat-card"><span>Lượt đăng ký còn hiệu lực</span><strong><?= $totalRegistrations ?></strong></div>
<div class="admin-stat-card"><span>Sự kiện sắp diễn ra</span><strong><?= $upcomingEvents ?></strong></div>
</div>
<div class="admin-panel"><div class="section-heading"><h2>Sự kiện mới cập nhật</h2><a href="/DACNTT-NHOM6-main/admin/events.php">Xem tất cả</a></div>
<div class="table-wrap"><table><thead><tr><th>Sự kiện</th><th>Ngày tổ chức</th><th>Trạng thái</th><th>Lượt đăng ký</th></tr></thead><tbody>
<?php foreach($recent as $event): ?><tr><td><?= e($event['title']) ?></td><td><?= date('d/m/Y H:i',strtotime($event['start_at'])) ?></td><td><?= e($event['status']) ?></td><td><?= (int)$event['registrations'] ?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="4">Chưa có dữ liệu sự kiện.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="admin-actions"><a class="btn btn-primary" href="/DACNTT-NHOM6-main/admin/event-form.php">+ Thêm sự kiện</a><a class="btn btn-outline" href="/DACNTT-NHOM6-main/admin/users.php">Quản lý người dùng</a><a class="btn btn-outline" href="/DACNTT-NHOM6-main/admin/registrations.php">Danh sách đăng ký</a></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
