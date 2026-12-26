<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use Illuminate\Http\Request;

class HoaDonController extends Controller
{
    // Số hóa đơn hiện trên mỗi trang
    const SO_HOA_DON_MOI_TRANG = 10;

    // Danh sách hóa đơn, có lọc theo tháng (?thang=2026-12) và phân trang.
    public function danhSach(Request $request)
    {
        $thang = $request->query('thang');

        // Bỏ qua tháng không đúng dạng năm-tháng, hiện tất cả hóa đơn.
        if (!is_string($thang) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $thang)) {
            $thang = null;
        }

        $danhSachHoaDon = HoaDon::with(['hopDong.phong', 'hopDong.khachThue'])
            ->when($thang, fn ($truyVan) => $truyVan->where('thang', $thang))
            ->orderByDesc('thang')
            ->orderByDesc('id')
            ->paginate(self::SO_HOA_DON_MOI_TRANG)
            ->withQueryString();

        return view('hoa-don.danh-sach', [
            'danhSachHoaDon' => $danhSachHoaDon,
            'thang' => $thang,
        ]);
    }

    // Trang chi tiết: hiện đủ từng khoản tiền của hóa đơn.
    public function chiTiet(HoaDon $hoaDon)
    {
        $hoaDon->load(['hopDong.phong', 'hopDong.khachThue']);

        return view('hoa-don.chi-tiet', ['hoaDon' => $hoaDon]);
    }
}
