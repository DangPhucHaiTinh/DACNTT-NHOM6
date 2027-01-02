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
1. Giải nén thư mục `DACNTT-NHOM6-main` vào `C:\xampp\htdocs\`.
2. Mở XAMPP và bật Apache, MySQL.
3. Truy cập `http://localhost/phpmyadmin`.
4. Import file `database.sql`.
5. Kiểm tra thông tin kết nối trong `config/database.php`.
6. Truy cập `http://localhost/DACNTT-NHOM6-main/`.

## Tài khoản quản trị mẫu
Sau khi import database:
- Email: `admin@example.com`
- Mật khẩu: `password`

**Lưu ý:** Đây là tài khoản mẫu để chạy thử. Hãy đổi mật khẩu trước khi triển khai thật.

## Cấu trúc
```text
DACNTT-NHOM6-main/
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


## Lưu ý khi tích hợp
Source ZIP này hiện chưa có các trang `login.php`, `register.php`, `logout.php`, `event.php` và `my-events.php`. Các trang này thuộc phần Authentication / Event detail / My Events của các thành viên phụ trách. Khi truy cập Admin mà chưa có phiên đăng nhập, `require_admin()` sẽ chuyển hướng đến `login.php`; nếu file đăng nhập chưa được ghép vào source thì trình duyệt sẽ báo 404. Hãy nhận các file này từ thành viên phụ trách trước khi kiểm thử luồng đăng nhập và phân quyền.

## Các phần đã bổ sung trong bản tích hợp
- Đăng ký tài khoản User, đăng nhập, đăng xuất và cập nhật hồ sơ.
- Tài khoản Admin mẫu được tạo từ `database.sql`: `admin@example.com` / `password`.
- Admin Dashboard, quản lý sự kiện, quản lý đăng ký và quản lý người dùng/phân quyền.
- Đăng ký công khai luôn tạo role `user`; không cho tự chọn quyền Admin.
- Đổi mật khẩu Admin mẫu sau khi đăng nhập thử nghiệm.
