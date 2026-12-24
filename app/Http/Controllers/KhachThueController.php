<?php

namespace App\Http\Controllers;

use App\Models\KhachThue;
use Illuminate\Http\Request;

class KhachThueController extends Controller
{
    // Số khách hiện trên mỗi trang
    const SO_KHACH_MOI_TRANG = 10;

    // Danh sách khách thuê, tìm theo họ tên hoặc số điện thoại (?tu_khoa=...), có phân trang.
    public function danhSach(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $danhSachKhach = KhachThue::query()
            ->when($tuKhoa !== '', function ($truyVan) use ($tuKhoa) {
                // Thoát ký tự % và _ để tìm đúng chữ người dùng gõ.
                $mau = '%' . addcslashes($tuKhoa, '%_\\') . '%';

                $truyVan->where(function ($dieuKien) use ($mau) {
                    $dieuKien->where('ho_ten', 'like', $mau)
                        ->orWhere('so_dien_thoai', 'like', $mau);
                });
            })
            ->orderBy('ho_ten')
            ->paginate(self::SO_KHACH_MOI_TRANG)
            ->withQueryString();

        return view('khach-thue.danh-sach', [
            'danhSachKhach' => $danhSachKhach,
            'tuKhoa' => $tuKhoa,
        ]);
    }
}
