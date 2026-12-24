# Event Management System

Bộ source khởi tạo cho đồ án website quản lý sự kiện, sử dụng PHP thuần và MySQL.

## Công nghệ
- PHP 8+
- MySQL
- HTML, CSS, JavaScript
- PDO (prepared statements)

## Chức năng nền tảng
- Đăng ký, đăng nhập, đăng xuất.
- Phân quyền `user` và `admin`.
- Xem danh sách, tìm kiếm và xem chi tiết sự kiện.
- Đăng ký / hủy đăng ký sự kiện.
- Xem các sự kiện đã đăng ký.
- Admin: thêm, sửa sự kiện, chuyển sự kiện sang trạng thái hủy và xem dashboard cơ bản.

## Cài đặt bằng XAMPP
1. Giải nén thư mục `EventManagement-Starter` vào `C:\xampp\htdocs\`.
2. Mở XAMPP và bật Apache, MySQL.
3. Truy cập `http://localhost/phpmyadmin`.
4. Import file `database.sql`.
5. Kiểm tra thông tin kết nối trong `config/database.php`.
6. Truy cập `http://localhost/EventManagement-Starter/`.

## Tài khoản quản trị mẫu
Sau khi import database:
- Email: `admin@example.com`
- Mật khẩu: `password`

**Lưu ý:** Đây là tài khoản mẫu để chạy thử. Hãy đổi mật khẩu trước khi triển khai thật.

## Cấu trúc
```text
EventManagement-Starter/
├── admin/
├── assets/
├── config/
├── includes/
├── actions/
├── index.php
├── event.php
├── my-events.php
├── login.php
├── register.php
├── logout.php
└── database.sql
```

## Phân chia phát triển nhóm
- Phạm Khắc Long: `login.php`, `register.php`, `logout.php`, `profile.php`, `includes/auth.php`
- Trần Thị Bảo Trân: `index.php`, `event.php`, `admin/events.php`, `admin/event-form.php` (bổ sung upload ảnh và hoàn thiện CRUD)
- Phạm Nhất Huy: `actions/register-event.php`, `actions/cancel-registration.php`
- Nguyễn Trần Khánh Lâm: `my-events.php`
- Đặng Phúc Hải Tịnh: `admin/index.php`, giao diện dùng chung, tích hợp và kiểm thử

Các thành viên cần thống nhất thay đổi database trước khi sửa `database.sql`. Source hiện tại là khung khởi đầu; một số phần như upload ảnh, chỉnh sửa hồ sơ, quản lý danh mục và quản lý người dùng cần được nhóm phát triển tiếp.
