<?php

namespace App\Http\Controllers;

use App\Models\KhachThue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    // Hiện form thêm khách thuê.
    public function formThem()
    {
        return view('khach-thue.form', ['khachThue' => new KhachThue()]);
    }

    // Kiểm tra dữ liệu và lưu khách mới.
    public function luu(Request $request)
    {
        $khachThue = KhachThue::create($this->kiemTra($request));

        return redirect()->route('khach-thue.danh-sach')
            ->with('thanh_cong', "Đã thêm khách {$khachThue->ho_ten}.");
    }

    // Hiện form sửa khách, điền sẵn thông tin hiện tại.
    public function formSua(KhachThue $khachThue)
    {
        return view('khach-thue.form', ['khachThue' => $khachThue]);
    }

    // Kiểm tra dữ liệu và cập nhật khách.
    public function capNhat(Request $request, KhachThue $khachThue)
    {
        $khachThue->update($this->kiemTra($request, $khachThue));

        return redirect()->route('khach-thue.danh-sach')
            ->with('thanh_cong', "Đã cập nhật khách {$khachThue->ho_ten}.");
    }

    // Xóa khách thuê. Khách đã có hợp đồng thì không cho xóa.
    public function xoa(KhachThue $khachThue)
    {
        if ($khachThue->coHopDong()) {
            return back()->with('loi', "Không thể xóa khách {$khachThue->ho_ten} vì khách đã có hợp đồng.");
        }

        $khachThue->delete();

        return back()->with('thanh_cong', "Đã xóa khách {$khachThue->ho_ten}.");
    }

    // Luật kiểm tra dùng chung cho thêm và sửa.
    // Nhập sai thì Laravel tự quay lại form, báo lỗi tiếng Việt và giữ dữ liệu đã nhập.
    private function kiemTra(Request $request, ?KhachThue $khachThue = null): array
    {
        // Bỏ khoảng trắng, dấu chấm, gạch ngang người dùng gõ kèm, ví dụ "0901 234 567" thành "0901234567".
        $request->merge([
            'so_dien_thoai' => preg_replace('/[\s.\-]/', '', (string) $request->input('so_dien_thoai')),
            'cccd' => preg_replace('/[\s.\-]/', '', (string) $request->input('cccd')),
        ]);

        return $request->validate([
            'ho_ten' => 'required|string|max:100',
            // Số điện thoại Việt Nam: đúng 10 chữ số, bắt đầu bằng 0.
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9}$/'],
            'cccd' => [
                'required', 'digits:12',
                // Không trùng CCCD khách khác; khi sửa thì bỏ qua chính khách đang sửa.
                Rule::unique('khach_thues', 'cccd')->ignore($khachThue?->id),
            ],
            'que_quan' => 'required|string|max:255',
        ], [
            'so_dien_thoai.regex' => 'Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng số 0.',
        ]);
    }
}
