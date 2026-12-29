<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$home = '/EventManagement-Starter/';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($home);
}

// Tránh so khớp hai chuỗi rỗng khi phiên chưa có mã CSRF.
csrf_token();
verify_csrf();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 4294967295],
]);
if (!$eventId) {
    flash('error', 'Mã sự kiện không hợp lệ.');
    redirect($home);
}

$userId = current_user()['id'];
$redirectTo = $home;

try {
    $pdo->beginTransaction();

    // Cả đăng ký và hủy đều khóa sự kiện trước khi thay đổi số chỗ.
    $stmt = $pdo->prepare(
        "SELECT capacity, start_at <= NOW() AS started
         FROM events WHERE id = ? AND status = 'published' FOR UPDATE"
    );
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();
    if (!$event) {
        throw new DomainException('Sự kiện không tồn tại hoặc không còn mở đăng ký.');
    }
    if ($event['started']) {
        throw new DomainException('Sự kiện đã bắt đầu, không thể đăng ký.');
    }

    if (is_file(__DIR__ . '/../event.php')) {
        $redirectTo = $home . 'event.php?id=' . $eventId;
    }

    $stmt = $pdo->prepare('SELECT id, status FROM registrations WHERE user_id = ? AND event_id = ?');
    $stmt->execute([$userId, $eventId]);
    $registration = $stmt->fetch();
    if ($registration && $registration['status'] === 'registered') {
        throw new DomainException('Bạn đã đăng ký sự kiện này.');
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'registered'");
    $stmt->execute([$eventId]);
    if ((int) $stmt->fetchColumn() >= (int) $event['capacity']) {
        throw new DomainException('Sự kiện đã hết chỗ.');
    }

    if ($registration) {
        // Mỗi cặp người dùng và sự kiện chỉ có một bản ghi, kể cả sau khi hủy.
        $stmt = $pdo->prepare("UPDATE registrations SET status = 'registered', registered_at = NOW() WHERE id = ?");
        $stmt->execute([$registration['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id, status) VALUES (?, ?, 'registered')");
        $stmt->execute([$userId, $eventId]);
    }

    $pdo->commit();
    flash('success', 'Đăng ký tham gia thành công.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($e instanceof DomainException) {
        flash('error', $e->getMessage());
    } else {
        error_log('register-event: ' . $e->getMessage());
        flash('error', 'Không thể đăng ký lúc này. Vui lòng thử lại sau.');
    }
}

redirect($redirectTo);
