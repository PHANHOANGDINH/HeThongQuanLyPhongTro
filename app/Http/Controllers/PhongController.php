<?php

namespace App\Http\Controllers;

use App\Models\Phong;
use Illuminate\Http\Request;

class PhongController extends Controller
{
    // Số phòng hiện trên mỗi trang
    const SO_PHONG_MOI_TRANG = 10;

    // Danh sách phòng, có lọc theo trạng thái (?trang_thai=trong) và phân trang.
    public function danhSach(Request $request)
    {
        $trangThai = $request->query('trang_thai');

        // Bỏ qua giá trị lọc không hợp lệ, hiện tất cả phòng.
        if (!array_key_exists($trangThai, Phong::DANH_SACH_TRANG_THAI)) {
            $trangThai = null;
        }

        $danhSachPhong = Phong::query()
            ->when($trangThai, fn ($truyVan) => $truyVan->where('trang_thai', $trangThai))
            ->orderBy('ten_phong')
            ->paginate(self::SO_PHONG_MOI_TRANG)
            ->withQueryString();

        // Đếm số phòng của từng trạng thái để hiện trên các nút lọc.
        $soLuong = Phong::selectRaw('trang_thai, count(*) as so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        return view('phong.danh-sach', [
            'danhSachPhong' => $danhSachPhong,
            'trangThai' => $trangThai,
            'soLuong' => $soLuong,
            'tongSoPhong' => $soLuong->sum(),
        ]);
    }
}
