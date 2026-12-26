<?php

namespace App\Http\Controllers;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\Phong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    // Hiện form lập hợp đồng, chỉ cho chọn phòng còn trống.
    public function formThem()
    {
        return view('hop-dong.form', [
            'danhSachPhong' => $this->phongTrong()->orderBy('ten_phong')->get(),
            'danhSachKhach' => KhachThue::orderBy('ho_ten')->get(),
        ]);
    }

    // Kiểm tra dữ liệu, lưu hợp đồng và chuyển phòng sang đang thuê.
    public function luu(Request $request)
    {
        $duLieu = $request->validate([
            'phong_id' => 'required|integer',
            'khach_thue_id' => 'required|integer|exists:khach_thues,id',
            'ngay_bat_dau' => 'required|date_format:Y-m-d',
            'ngay_ket_thuc' => 'required|date_format:Y-m-d|after:ngay_bat_dau',
            'tien_coc' => 'required|integer|min:0|max:1000000000',
        ], [
            'ngay_ket_thuc.after' => 'Ngày kết thúc phải sau ngày bắt đầu.',
        ]);

        // Lưu hợp đồng và đổi trạng thái phòng phải cùng thành công, lỗi một bước thì hủy cả hai.
        $phong = DB::transaction(function () use ($duLieu) {
            // Khóa dòng phòng để hai người không cùng lập hợp đồng cho một phòng.
            $phong = $this->phongTrong()->lockForUpdate()->find($duLieu['phong_id']);

            if ($phong === null) {
                throw ValidationException::withMessages([
                    'phong_id' => 'Phòng không tồn tại hoặc không còn trống.',
                ]);
            }

            // Chốt giá thuê theo giá phòng lúc ký, sau này phòng đổi giá thì hợp đồng cũ không đổi.
            HopDong::create($duLieu + ['gia_thue' => $phong->gia_thue]);
            $phong->update(['trang_thai' => Phong::DANG_THUE]);

            return $phong;
        });

        return redirect()->route('hop-dong.danh-sach')
            ->with('thanh_cong', "Đã lập hợp đồng phòng {$phong->ten_phong}.");
    }

    // Kết thúc hợp đồng và trả phòng về còn trống.
    public function ketThuc(HopDong $hopDong)
    {
        $daKetThuc = DB::transaction(function () use ($hopDong) {
            // Chỉ đổi khi còn hiệu lực, bấm hai lần thì lần sau không ảnh hưởng đến phòng.
            $soDong = HopDong::whereKey($hopDong->id)
                ->where('trang_thai', HopDong::HIEU_LUC)
                ->update(['trang_thai' => HopDong::DA_KET_THUC]);

            if ($soDong === 0) {
                return false;
            }

            $hopDong->phong->update(['trang_thai' => Phong::TRONG]);

            return true;
        });

        if (!$daKetThuc) {
            return redirect()->route('hop-dong.danh-sach')
                ->with('loi', 'Hợp đồng này đã kết thúc trước đó.');
        }

        return redirect()->route('hop-dong.danh-sach')
            ->with('thanh_cong', "Đã kết thúc hợp đồng phòng {$hopDong->phong->ten_phong}.");
    }

    // Phòng cho thuê được: trạng thái còn trống và không có hợp đồng nào đang hiệu lực.
    private function phongTrong()
    {
        return Phong::where('trang_thai', Phong::TRONG)
            ->whereNotIn('id', HopDong::where('trang_thai', HopDong::HIEU_LUC)->select('phong_id'));
    }
}
