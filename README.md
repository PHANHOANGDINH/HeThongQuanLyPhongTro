# Hệ thống quản lý phòng trọ

Đồ án môn PHP mã nguồn mở. Website quản lý phòng trọ viết bằng Laravel 12 theo mô hình MVC.

## Yêu cầu

- XAMPP có PHP 8.2 trở lên (bản PHP 8.0, 8.1 không chạy được Laravel 12).
- Composer.
- MySQL của XAMPP: user `root`, không mật khẩu.

## Cài đặt

1. Mở XAMPP, bật **MySQL**. Vào phpMyAdmin tạo database tên `phong_tro` (bảng mã `utf8mb4_unicode_ci`).
2. Mở terminal trong thư mục project và chạy lần lượt:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

3. Mở trình duyệt vào http://127.0.0.1:8000

Nếu MySQL của XAMPP không chạy ở cổng 3306, sửa `DB_PORT` trong file `.env` cho đúng.

## Tài khoản đăng nhập

| Email | Mật khẩu |
|---|---|
| admin@gmail.com | 123456 |

## Cấu trúc MVC

| Thành phần | Thư mục | Vai trò |
|---|---|---|
| Model | `app/Models` | Làm việc với bảng trong database |
| View | `resources/views` | Giao diện Blade, mọi trang `@extends('layout')` |
| Controller | `app/Http/Controllers` | Nhận yêu cầu, gọi Model, trả về View |
| Route | `routes/web.php` | Khai báo đường dẫn nào gọi Controller nào |

Các file dùng chung:

- `resources/views/layout.blade.php`: khung trang có menu trái và thanh trên.
- `resources/views/thong-bao.blade.php`: hiện `session('thanh_cong')`, `session('loi')` và lỗi nhập liệu.
- `public/css/style.css`: mọi chỉnh sửa giao diện để ở đây.
- `lang/vi/validation.php`: thông báo lỗi nhập liệu tiếng Việt.

Trang mới viết theo mẫu:

```blade
@extends('layout')

@section('tieu_de', 'Danh sách phòng')

@section('noi_dung')
    <div class="khung">...</div>
@endsection
```

Route mới đặt trong nhóm `middleware('auth')` của `routes/web.php`, ở chỗ có chú thích tên mình.

## Quy ước nhóm

- Mỗi task một nhánh, đặt tên `KAN-xx-ten`, ví dụ `KAN-13-danh-sach-phong`.
- Commit ghi mã task ở đầu, ví dụ `KAN-13 Them trang danh sach phong`.
- Làm xong tạo Pull Request vào `main`, không push thẳng lên `main`.
- Đặt tên bằng tiếng Việt không dấu: `PhongController`, `danhSach()`, `$thongBao`.
