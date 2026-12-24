<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = ['title'=>'','description'=>'','location'=>'','start_at'=>'','end_at'=>'','capacity'=>50,'category_id'=>'','status'=>'published','image'=>null];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) exit('Không tìm thấy sự kiện.');
    $event = $found;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
        trim($_POST['title'] ?? ''),
        trim($_POST['description'] ?? ''),
        trim($_POST['location'] ?? ''),
        str_replace('T', ' ', $_POST['start_at'] ?? '') . ':00',
        str_replace('T', ' ', $_POST['end_at'] ?? '') . ':00',
        max(1, (int)($_POST['capacity'] ?? 1)),
        (int)($_POST['category_id'] ?? 0),
        $_POST['status'] ?? 'published'
    ];
    if ($data[0] === '' || $data[2] === '') $errors[] = 'Tên sự kiện và địa điểm không được để trống.';

    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE events SET title=?,description=?,location=?,start_at=?,end_at=?,capacity=?,category_id=?,status=? WHERE id=?");
            $stmt->execute([...$data, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO events (title,description,location,start_at,end_at,capacity,category_id,status,created_by) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->execute([...$data, current_user()['id']]);
        }
        flash('success', 'Đã lưu sự kiện.');
        redirect('/EventManagement-Starter/admin/events.php');
    }
}

$categories = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();
$pageTitle = $id ? 'Sửa sự kiện' : 'Thêm sự kiện';
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card"><h1><?= $id ? 'Sửa sự kiện' : 'Thêm sự kiện' ?></h1>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Tên sự kiện</label><input name="title" required value="<?= e($event['title']) ?>">
<label>Mô tả</label><textarea name="description" rows="5"><?= e($event['description']) ?></textarea>
<label>Địa điểm</label><input name="location" required value="<?= e($event['location']) ?>">
<label>Thời gian bắt đầu</label><input type="datetime-local" name="start_at" required value="<?= $event['start_at'] ? date('Y-m-d\TH:i', strtotime($event['start_at'])) : '' ?>">
<label>Thời gian kết thúc</label><input type="datetime-local" name="end_at" required value="<?= $event['end_at'] ? date('Y-m-d\TH:i', strtotime($event['end_at'])) : '' ?>">
<label>Sức chứa</label><input type="number" min="1" name="capacity" value="<?= (int)$event['capacity'] ?>">
<label>Danh mục</label><select name="category_id" required>
<?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (int)$event['category_id'] === (int)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?>
</select>
<label>Trạng thái</label><select name="status"><option value="published">published</option><option value="draft">draft</option><option value="cancelled">cancelled</option></select>
<button class="btn btn-primary" type="submit">Lưu sự kiện</button>
<a class="btn btn-outline" href="/EventManagement-Starter/admin/events.php">Quay lại</a>
</form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
