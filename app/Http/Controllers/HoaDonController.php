<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use App\Models\HopDong;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    // Hiện form lập hóa đơn. Chọn hợp đồng trước (?hop_dong_id=1) để lấy chỉ số cũ của phòng.
    public function formThem(Request $request)
    {
        $danhSachHopDong = HopDong::with(['phong', 'khachThue'])
            ->where('trang_thai', HopDong::HIEU_LUC)
            ->get()
            ->sortBy('phong.ten_phong');

        $hopDong = $danhSachHopDong->firstWhere('id', (int) $request->query('hop_dong_id'));

        return view('hoa-don.form', [
            'danhSachHopDong' => $danhSachHopDong,
            'hopDong' => $hopDong,
            'hoaDonTruoc' => $hopDong ? $this->hoaDonGanNhat($hopDong) : null,
        ]);
    }

    // Kiểm tra dữ liệu, tính tiền và lưu hóa đơn.
    public function luu(Request $request)
    {
        $request->validate([
            'hop_dong_id' => [
                'required', 'integer',
                Rule::exists('hop_dongs', 'id')->where('trang_thai', HopDong::HIEU_LUC),
            ],
        ]);

        $hopDong = HopDong::with('phong')->findOrFail($request->input('hop_dong_id'));
        $hoaDonTruoc = $this->hoaDonGanNhat($hopDong);

        // Đã có hóa đơn trước thì luôn lấy số cũ từ đó, không nhận số cũ gửi từ form.
        if ($hoaDonTruoc) {
            $request->merge([
                'chi_so_dien_cu' => $hoaDonTruoc->chi_so_dien_moi,
                'chi_so_nuoc_cu' => $hoaDonTruoc->chi_so_nuoc_moi,
            ]);
        }

        $duLieu = $request->validate([
            'thang' => [
                'bail', 'required', 'date_format:Y-m',
                Rule::unique('hoa_dons', 'thang')->where('hop_dong_id', $hopDong->id),
                $this->kiemTraThang($hopDong, $hoaDonTruoc),
            ],
            'chi_so_dien_cu' => 'required|integer|min:0|max:9999999',
            'chi_so_dien_moi' => 'bail|required|integer|max:9999999|gte:chi_so_dien_cu',
            'don_gia_dien' => 'required|integer|min:0|max:1000000',
            'chi_so_nuoc_cu' => 'required|integer|min:0|max:9999999',
            'chi_so_nuoc_moi' => 'bail|required|integer|max:9999999|gte:chi_so_nuoc_cu',
            'don_gia_nuoc' => 'required|integer|min:0|max:1000000',
            'tien_dich_vu' => 'required|integer|min:0|max:1000000000',
        ], [
            'thang.unique' => 'Hợp đồng này đã có hóa đơn trong tháng đã chọn.',
            'chi_so_dien_moi.gte' => 'Chỉ số điện mới không được nhỏ hơn chỉ số cũ.',
            'chi_so_nuoc_moi.gte' => 'Chỉ số nước mới không được nhỏ hơn chỉ số cũ.',
        ]);

        $hoaDon = new HoaDon($duLieu);
        $hoaDon->hop_dong_id = $hopDong->id;
        $hoaDon->tien_phong = $hopDong->gia_thue;
        $hoaDon->tong_tien = $hoaDon->tinhTongTien();
        $hoaDon->save();

        return redirect()->route('hoa-don.chi-tiet', $hoaDon)
            ->with('thanh_cong', "Đã lập hóa đơn tháng {$hoaDon->tenThang()} cho phòng {$hopDong->phong->ten_phong}.");
    }

    // Ghi nhận đã thu tiền và lưu lại thời điểm thu.
    public function daThu(HoaDon $hoaDon)
    {
        // Chỉ đổi khi chưa thu, bấm hai lần thì ngày thu đầu tiên vẫn giữ nguyên.
        $soDong = HoaDon::whereKey($hoaDon->id)
            ->where('trang_thai', HoaDon::CHUA_THU)
            ->update(['trang_thai' => HoaDon::DA_THU, 'ngay_thu' => now()]);

        if ($soDong === 0) {
            return redirect()->route('hoa-don.chi-tiet', $hoaDon)
                ->with('loi', 'Hóa đơn này đã được thu trước đó.');
        }

        return redirect()->route('hoa-don.chi-tiet', $hoaDon)
            ->with('thanh_cong', 'Đã ghi nhận thu tiền.');
    }

    // Hóa đơn gần nhất của phòng, kể cả của khách thuê trước, vì đồng hồ điện nước đi theo phòng.
    private function hoaDonGanNhat(HopDong $hopDong): ?HoaDon
    {
        return HoaDon::whereHas('hopDong', fn ($truyVan) => $truyVan->where('phong_id', $hopDong->phong_id))
            ->orderByDesc('thang')
            ->orderByDesc('id')
            ->first();
    }

    // Tháng phải nằm trong khoảng hợp lý. Chuỗi năm-tháng so sánh trực tiếp được, ví dụ "2026-09" < "2026-12".
    private function kiemTraThang(HopDong $hopDong, ?HoaDon $hoaDonTruoc): \Closure
    {
        return function ($tenO, $thang, $baoLoi) use ($hopDong, $hoaDonTruoc) {
            if ($thang > now()->format('Y-m')) {
                $baoLoi('Không lập hóa đơn cho tháng chưa đến.');
            } elseif ($thang < $hopDong->ngay_bat_dau->format('Y-m')) {
                $baoLoi('Tháng lập hóa đơn không được trước tháng bắt đầu hợp đồng.');
            } elseif ($hoaDonTruoc && $thang < $hoaDonTruoc->thang) {
                $baoLoi("Phòng này đã có hóa đơn tháng {$hoaDonTruoc->tenThang()}, không lập được cho tháng trước đó.");
            }
        };
    }

    // Trang chi tiết: hiện đủ từng khoản tiền của hóa đơn.
    public function chiTiet(HoaDon $hoaDon)
    {
        $hoaDon->load(['hopDong.phong', 'hopDong.khachThue']);

        return view('hoa-don.chi-tiet', ['hoaDon' => $hoaDon]);
    }
}
