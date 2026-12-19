<?php

namespace App\Http\Controllers;

class TrangChuController extends Controller
{
    // Hiện trang báo chức năng đang xây dựng cho các đường dẫn chưa có.
    public function dangXayDung()
    {
        return view('dang-xay-dung');
    }
}
