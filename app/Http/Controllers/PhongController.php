<?php

namespace App\Http\Controllers;

use App\Models\Phong;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    // Hiện form thêm phòng.
    public function formThem()
    {
        return view('phong.form', [
            'phong' => new Phong(),
            'danhSachDienTich' => $this->danhSachDienTich(),
        ]);
    }

    // Kiểm tra dữ liệu và lưu phòng mới.
    public function luu(Request $request)
    {
        $phong = Phong::create($this->kiemTra($request));

        return redirect()->route('phong.danh-sach')
            ->with('thanh_cong', "Đã thêm phòng {$phong->ten_phong}.");
    }

    // Hiện form sửa phòng, điền sẵn thông tin hiện tại.
    public function formSua(Phong $phong)
    {
        return view('phong.form', [
            'phong' => $phong,
            'danhSachDienTich' => $this->danhSachDienTich($phong),
        ]);
    }

    // Kiểm tra dữ liệu và cập nhật phòng.
    public function capNhat(Request $request, Phong $phong)
    {
        $phong->update($this->kiemTra($request, $phong));

        return redirect()->route('phong.danh-sach')
            ->with('thanh_cong', "Đã cập nhật phòng {$phong->ten_phong}.");
    }

    // Xóa phòng. Phòng đã có hợp đồng thì không cho xóa.
    public function xoa(Phong $phong)
    {
        if ($phong->coHopDong()) {
            return back()->with('loi', "Không thể xóa phòng {$phong->ten_phong} vì phòng đã có hợp đồng.");
        }

        $phong->delete();

        return back()->with('thanh_cong', "Đã xóa phòng {$phong->ten_phong}.");
    }

    // Luật kiểm tra dùng chung cho thêm và sửa.
    // Nhập sai thì Laravel tự quay lại form, báo lỗi tiếng Việt và giữ dữ liệu đã nhập.
    private function kiemTra(Request $request, ?Phong $phong = null): array
    {
        return $request->validate([
            'ten_phong' => [
                'required', 'string', 'max:50',
                // Không trùng tên phòng khác; khi sửa thì bỏ qua chính phòng đang sửa.
                Rule::unique('phongs', 'ten_phong')->ignore($phong?->id),
            ],
            'gia_thue' => 'required|integer|min:0|max:1000000000',
            // Chỉ nhận diện tích có trong danh sách chọn (khi sửa, nhận cả diện tích cũ của phòng).
            'dien_tich' => ['required', 'numeric', Rule::in($this->danhSachDienTich($phong))],
            'trang_thai' => ['required', Rule::in(array_keys(Phong::DANH_SACH_TRANG_THAI))],
        ]);
    }

    // Danh sách diện tích cho chọn. Phòng cũ có diện tích ngoài danh sách thì thêm vào để không mất khi sửa.
    private function danhSachDienTich(?Phong $phong = null): array
    {
        $danhSach = Phong::DANH_SACH_DIEN_TICH;

        if ($phong?->dien_tich !== null && !in_array((float) $phong->dien_tich, $danhSach)) {
            $danhSach[] = (float) $phong->dien_tich;
            sort($danhSach);
        }

        return $danhSach;
    }
}
