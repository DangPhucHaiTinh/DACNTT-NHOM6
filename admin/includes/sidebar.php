<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
<div class="admin-logo">Event<span>ly</span><small>ADMIN PANEL</small></div>
<nav class="admin-nav">
<a class="<?= $currentPage==='index.php'?'active':'' ?>" href="/DACNTT-NHOM6-main/admin/index.php">▦ &nbsp; Dashboard</a>
<a class="<?= in_array($currentPage,['events.php','event-form.php'])?'active':'' ?>" href="/DACNTT-NHOM6-main/admin/events.php">◷ &nbsp; Quản lý sự kiện</a>
<a class="<?= $currentPage==='registrations.php'?'active':'' ?>" href="/DACNTT-NHOM6-main/admin/registrations.php">♧ &nbsp; Danh sách đăng ký</a>
<a class="<?= $currentPage==='users.php'?'active':'' ?>" href="/DACNTT-NHOM6-main/admin/users.php">♙ &nbsp; Quản lý người dùng</a>
<div class="admin-nav-label">HỆ THỐNG</div>
<a href="/DACNTT-NHOM6-main/">← &nbsp; Về trang chủ</a>
<a href="/DACNTT-NHOM6-main/profile.php">⚙ &nbsp; Hồ sơ cá nhân</a>
<a href="/DACNTT-NHOM6-main/logout.php">↪ &nbsp; Đăng xuất</a>
</nav></aside>
