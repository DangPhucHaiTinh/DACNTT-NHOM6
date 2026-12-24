<?php
require_once __DIR__ . '/includes/bootstrap.php';

$q = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: null;

$sql = "SELECT e.*, c.name AS category_name
        FROM events e
        LEFT JOIN categories c ON c.id = e.category_id
        WHERE e.status = 'published' AND e.start_at >= NOW()";
$params = [];

if ($q !== '') {
    $sql .= " AND (e.title LIKE :q OR e.location LIKE :q)";
    $params['q'] = '%' . $q . '%';
}
if ($categoryId) {
    $sql .= " AND e.category_id = :category_id";
    $params['category_id'] = $categoryId;
}
$sql .= " ORDER BY e.start_at ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$pageTitle = 'Khám phá sự kiện';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <p class="eyebrow">DISCOVER · CONNECT · EXPERIENCE</p>
    <h1>Tìm sự kiện phù hợp<br>với bạn</h1>
    <p>Khám phá các sự kiện thú vị và đăng ký tham gia chỉ với vài thao tác.</p>
</section>

<form class="filter-bar" method="get">
    <input type="search" name="q" placeholder="Tìm theo tên hoặc địa điểm..." value="<?= e($q) ?>">
    <select name="category">
        <option value="">Tất cả danh mục</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Tìm kiếm</button>
</form>

<div class="section-heading">
    <div><p class="eyebrow">UPCOMING EVENTS</p><h2>Sự kiện sắp diễn ra</h2></div>
    <span class="muted"><?= count($events) ?> sự kiện</span>
</div>

<div class="event-grid">
<?php foreach ($events as $event): ?>
    <article class="event-card">
        <?php if ($event['image']): ?>
            <img class="event-image" src="/EventManagement-Starter/uploads/<?= e($event['image']) ?>" alt="<?= e($event['title']) ?>">
        <?php else: ?>
            <div class="event-placeholder">EVENT</div>
        <?php endif; ?>
        <div class="event-card-body">
            <span class="tag"><?= e($event['category_name'] ?? 'Khác') ?></span>
            <h3><?= e($event['title']) ?></h3>
            <p class="muted">📍 <?= e($event['location']) ?></p>
            <p class="muted">🗓 <?= date('d/m/Y H:i', strtotime($event['start_at'])) ?></p>
            <a class="btn btn-dark btn-block" href="/EventManagement-Starter/event.php?id=<?= (int)$event['id'] ?>">Xem chi tiết</a>
        </div>
    </article>
<?php endforeach; ?>
</div>
<?php if (!$events): ?><div class="empty-state">Chưa có sự kiện phù hợp.</div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
