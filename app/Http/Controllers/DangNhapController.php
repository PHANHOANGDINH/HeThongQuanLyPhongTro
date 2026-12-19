<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DangNhapController extends Controller
{
    // Hiện form đăng nhập.
    public function form()
    {
        return view('dang-nhap');
    }

    // Kiểm tra email, mật khẩu và đăng nhập nếu đúng.
    public function dangNhap(Request $request)
    {
        $duLieu = $request->validate([
            'email' => 'required|email',
            'mat_khau' => 'required',
        ]);

        $thongTin = ['email' => $duLieu['email'], 'password' => $duLieu['mat_khau']];

        if (!Auth::attempt($thongTin)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('trang-chu'));
    }

    // Đăng xuất, xóa phiên làm việc và quay về trang đăng nhập.
    public function dangXuat(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('thanh_cong', 'Bạn đã đăng xuất.');
    }
}
