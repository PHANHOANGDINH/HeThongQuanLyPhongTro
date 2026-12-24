<?php

use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\KhachThueController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\TrangChuController;
use Illuminate\Support\Facades\Route;

// Chỉ dành cho người chưa đăng nhập, giới hạn 10 lần gửi mỗi phút để chống dò mật khẩu.
Route::middleware(['guest', 'throttle:10,1'])->group(function () {
    Route::get('/dang-nhap', [DangNhapController::class, 'form'])->name('login');
    Route::post('/dang-nhap', [DangNhapController::class, 'dangNhap'])->name('dang-nhap');
});

// Phải đăng nhập mới vào được.
Route::middleware('auth')->group(function () {
    Route::get('/', [TrangChuController::class, 'index'])->name('trang-chu');
    Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])->name('dang-xuat');

    // Oanh: thêm route Phòng (/phong) và Khách thuê (/khach-thue) ở đây.
    Route::get('/phong', [PhongController::class, 'danhSach'])->name('phong.danh-sach');
    Route::get('/phong/them', [PhongController::class, 'formThem'])->name('phong.them');
    Route::post('/phong', [PhongController::class, 'luu'])->name('phong.luu');
    Route::get('/phong/{phong}/sua', [PhongController::class, 'formSua'])->name('phong.sua');
    Route::put('/phong/{phong}', [PhongController::class, 'capNhat'])->name('phong.cap-nhat');

    Route::get('/khach-thue', [KhachThueController::class, 'danhSach'])->name('khach-thue.danh-sach');

    // Phát: thêm route Hợp đồng (/hop-dong) và Hóa đơn (/hoa-don) ở đây.

    // Đường dẫn chưa có trang thì hiện "Chức năng đang được xây dựng" thay cho lỗi 404.
    Route::fallback([TrangChuController::class, 'dangXayDung']);
});
