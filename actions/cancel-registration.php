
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

// Quay lại trang sự kiện đã đăng ký nếu file tồn tại.
$redirectTo = is_file(__DIR__ . '/../my-events.php')
    ? $home . 'my-events.php'
    : $home;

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
    redirect($redirectTo);
}

try {
    $pdo->beginTransaction();

    // Khóa sự kiện để tránh xung đột khi đăng ký hoặc hủy đăng ký.
    $stmt = $pdo->prepare(
        "SELECT start_at <= NOW() AS started
         FROM events
         WHERE id = ? AND status = 'published'
         FOR UPDATE"
    );

    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        throw new DomainException(
            'Sự kiện không tồn tại hoặc không còn được công bố.'
        );
    }

    // Không cho phép hủy đăng ký khi sự kiện đã bắt đầu.
    if ($event['started']) {
        throw new DomainException(
            'Sự kiện đã bắt đầu, không thể hủy đăng ký.'
        );
    }

    // Cập nhật trạng thái đăng ký thành cancelled.
    $stmt = $pdo->prepare(
        "UPDATE registrations
         SET status = 'cancelled'
         WHERE user_id = ?
           AND event_id = ?
           AND status = 'registered'"
    );

    $stmt->execute([
        current_user()['id'],
        $eventId
    ]);

    if ($stmt->rowCount() === 0) {
        throw new DomainException(
            'Bạn không có đăng ký đang hoạt động cho sự kiện này.'
        );
    }

    $pdo->commit();

    flash('success', 'Đã hủy đăng ký.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof DomainException) {
        flash('error', $e->getMessage());
    } else {
        error_log('cancel-registration: ' . $e->getMessage());

        flash(
            'error',
            'Không thể hủy đăng ký lúc này. Vui lòng thử lại sau.'
        );
    }
}

// Quay lại trang phù hợp.
redirect($redirectTo);
