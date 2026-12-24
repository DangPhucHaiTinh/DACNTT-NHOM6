<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/EventManagement-Starter/');
verify_csrf();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("UPDATE registrations SET status='cancelled' WHERE user_id=? AND event_id=? AND status='registered'");
$stmt->execute([current_user()['id'], $eventId ?: 0]);
flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Đã hủy đăng ký.' : 'Không tìm thấy đăng ký đang hoạt động.');
redirect('/EventManagement-Starter/my-events.php');
