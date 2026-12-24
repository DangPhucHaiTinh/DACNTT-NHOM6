<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/EventManagement-Starter/');
verify_csrf();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id,capacity FROM events WHERE id=? AND status='published' FOR UPDATE");
    $stmt->execute([$eventId ?: 0]);
    $event = $stmt->fetch();
    if (!$event) throw new RuntimeException('Sự kiện không tồn tại.');

    $count = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=? AND status='registered'");
    $count->execute([$event['id']]);
    if ((int)$count->fetchColumn() >= (int)$event['capacity']) {
        throw new RuntimeException('Sự kiện đã hết chỗ.');
    }

    $existing = $pdo->prepare("SELECT id,status FROM registrations WHERE user_id=? AND event_id=?");
    $existing->execute([current_user()['id'], $event['id']]);
    $row = $existing->fetch();

    if ($row && $row['status'] === 'registered') {
        throw new RuntimeException('Bạn đã đăng ký sự kiện này.');
    } elseif ($row) {
        $update = $pdo->prepare("UPDATE registrations SET status='registered', registered_at=NOW() WHERE id=?");
        $update->execute([$row['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO registrations (user_id,event_id,status) VALUES (?,?,'registered')");
        $insert->execute([current_user()['id'], $event['id']]);
    }

    $pdo->commit();
    flash('success', 'Đăng ký tham gia thành công.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Không thể đăng ký lúc này.');
}
redirect('/EventManagement-Starter/event.php?id=' . (int)$eventId);
