# Event Management System

## 1. Giới thiệu
Event Management System là website quản lý sự kiện, cho phép người dùng tìm kiếm, xem thông tin và đăng ký tham gia các sự kiện. Hệ thống cung cấp khu vực quản trị giúp Admin quản lý sự kiện, người dùng và danh sách đăng ký.

## 2. Công nghệ sử dụng
- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5
- **Backend:** PHP
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Version Control:** Git & GitHub

## 3. Chức năng chính

### Người dùng (User)
- Đăng ký, đăng nhập và quản lý tài khoản.
- Xem danh sách và chi tiết sự kiện.
- Tìm kiếm và lọc sự kiện.
- Đăng ký tham gia sự kiện.
- Quản lý các sự kiện đã đăng ký.
- Xem lịch sử tham gia.

### Quản trị viên (Admin)
- Quản lý sự kiện (Thêm, Sửa, Xóa).
- Quản lý danh mục sự kiện.
- Quản lý tài khoản người dùng.
- Quản lý danh sách đăng ký.
- Thống kê sự kiện và người tham gia.

## 4. Cài đặt và chạy dự án

1. Clone repository:
   ```bash
   git clone <repository-url>
   ```

2. Đưa thư mục project vào `htdocs` của XAMPP.

3. Khởi động Apache và MySQL trong XAMPP.

4. Truy cập phpMyAdmin và tạo database.

5. Import file `database.sql` vào database vừa tạo.

6. Cấu hình kết nối MySQL trong file cấu hình của project.

7. Truy cập website:
   ```text
   http://localhost/<project-folder>/
   ```

## 5. Cấu trúc dự án

```text
EventManagement/
├── config/
├── controllers/
├── models/
├── views/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── uploads/
├── includes/
├── database.sql
└── index.php
```

## 6. Thành viên nhóm

| STT | Thành viên | Công việc |
|---|---|---|
| 1 | [Tên thành viên 1] | Tài khoản và phân quyền |
| 2 | [Tên thành viên 2] | Quản lý sự kiện |
| 3 | [Tên thành viên 3] | Đăng ký tham gia sự kiện |
| 4 | [Tên thành viên 4] | Quản lý sự kiện cá nhân và lịch sử |
| 5 | [Tên thành viên 5] | Admin Dashboard và tích hợp |

---

**Project:** Event Management System  
**Course:** Web Programming  
**Language:** PHP
