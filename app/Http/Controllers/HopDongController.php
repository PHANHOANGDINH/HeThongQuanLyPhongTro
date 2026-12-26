<?php

namespace App\Http\Controllers;

use App\Models\HopDong;

class HopDongController extends Controller
{
    // Số hợp đồng hiện trên mỗi trang
    const SO_HOP_DONG_MOI_TRANG = 10;

    // Danh sách hợp đồng, mới lập hiện trước, có phân trang.
    public function danhSach()
    {
        // with() lấy sẵn phòng và khách để không phải truy vấn lại ở từng dòng.
        $danhSachHopDong = HopDong::with(['phong', 'khachThue'])
            ->latest('id')
            ->paginate(self::SO_HOP_DONG_MOI_TRANG);

        return view('hop-dong.danh-sach', ['danhSachHopDong' => $danhSachHopDong]);
    }
}
