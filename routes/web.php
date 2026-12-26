<?php

use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\HopDongController;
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
    Route::get('/khach-thue/them', [KhachThueController::class, 'formThem'])->name('khach-thue.them');
    Route::post('/khach-thue', [KhachThueController::class, 'luu'])->name('khach-thue.luu');
    Route::get('/khach-thue/{khachThue}/sua', [KhachThueController::class, 'formSua'])->name('khach-thue.sua');
    Route::put('/khach-thue/{khachThue}', [KhachThueController::class, 'capNhat'])->name('khach-thue.cap-nhat');

    // Phát: thêm route Hợp đồng (/hop-dong) và Hóa đơn (/hoa-don) ở đây.
    Route::get('/hop-dong', [HopDongController::class, 'danhSach'])->name('hop-dong.danh-sach');
    Route::get('/hop-dong/them', [HopDongController::class, 'formThem'])->name('hop-dong.them');
    Route::post('/hop-dong', [HopDongController::class, 'luu'])->name('hop-dong.luu');
    Route::post('/hop-dong/{hopDong}/ket-thuc', [HopDongController::class, 'ketThuc'])->name('hop-dong.ket-thuc');

    Route::get('/hoa-don', [HoaDonController::class, 'danhSach'])->name('hoa-don.danh-sach');
    Route::get('/hoa-don/them', [HoaDonController::class, 'formThem'])->name('hoa-don.them');
    Route::post('/hoa-don', [HoaDonController::class, 'luu'])->name('hoa-don.luu');
    Route::get('/hoa-don/{hoaDon}', [HoaDonController::class, 'chiTiet'])->name('hoa-don.chi-tiet');
    Route::post('/hoa-don/{hoaDon}/da-thu', [HoaDonController::class, 'daThu'])->name('hoa-don.da-thu');

    // Đường dẫn chưa có trang thì hiện "Chức năng đang được xây dựng" thay cho lỗi 404.
    Route::fallback([TrangChuController::class, 'dangXayDung']);
});
