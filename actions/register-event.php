
<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_login();

// Tự xác định thư mục gốc của website.
$home = rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '/') . '/';

// Chỉ cho phép gửi yêu cầu bằng POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($home);
}

// Kiểm tra CSRF token.
csrf_token();
verify_csrf();

// Kiểm tra mã sự kiện.
$eventId = filter_input(
    INPUT_POST,
    'event_id',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 4294967295
        ]
    ]
);

if (!$eventId) {
    flash('error', 'Mã sự kiện không hợp lệ.');
    redirect($home);
}

$userId = current_user()['id'];

// Mặc định quay về trang chủ.
$redirectTo = $home;

try {
    $pdo->beginTransaction();

    // Khóa sự kiện để tránh xung đột khi đăng ký hoặc hủy đăng ký.
    $stmt = $pdo->prepare(
        "SELECT capacity, start_at <= NOW() AS started
         FROM events
         WHERE id = ? AND status = 'published'
         FOR UPDATE"
    );

    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        throw new DomainException(
            'Sự kiện không tồn tại hoặc không còn mở đăng ký.'
        );
    }

    if ($event['started']) {
        throw new DomainException(
            'Sự kiện đã bắt đầu, không thể đăng ký.'
        );
    }

    // Nếu có trang chi tiết sự kiện thì quay về trang đó.
    if (is_file(__DIR__ . '/../event.php')) {
        $redirectTo = $home . 'event.php?id=' . $eventId;
    }

    // Kiểm tra người dùng đã đăng ký sự kiện chưa.
    $stmt = $pdo->prepare(
        'SELECT id, status
         FROM registrations
         WHERE user_id = ? AND event_id = ?'
    );

    $stmt->execute([$userId, $eventId]);
    $registration = $stmt->fetch();

    if ($registration && $registration['status'] === 'registered') {
        throw new DomainException(
            'Bạn đã đăng ký sự kiện này.'
        );
    }

    // Kiểm tra số lượng chỗ còn lại.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM registrations
         WHERE event_id = ? AND status = 'registered'"
    );

    $stmt->execute([$eventId]);

    if ((int) $stmt->fetchColumn() >= (int) $event['capacity']) {
        throw new DomainException('Sự kiện đã hết chỗ.');
    }

    if ($registration) {
        // Khôi phục đăng ký đã hủy trước đó.
        $stmt = $pdo->prepare(
            "UPDATE registrations
             SET status = 'registered',
                 registered_at = NOW()
             WHERE id = ?"
        );

        $stmt->execute([$registration['id']]);

    } else {
        // Tạo đăng ký mới.
        $stmt = $pdo->prepare(
            "INSERT INTO registrations (user_id, event_id, status)
             VALUES (?, ?, 'registered')"
        );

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

        flash(
            'error',
            'Không thể đăng ký lúc này. Vui lòng thử lại sau.'
        );
    }
}

// Quay về trang phù hợp.
redirect($redirectTo);
