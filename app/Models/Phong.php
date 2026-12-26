<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Phong extends Model
{
    // Các trạng thái của phòng
    const TRONG = 'trong';
    const DANG_THUE = 'dang_thue';
    const DANG_SUA = 'dang_sua';

    const DANH_SACH_TRANG_THAI = [
        self::TRONG => 'Còn trống',
        self::DANG_THUE => 'Đang thuê',
        self::DANG_SUA => 'Đang sửa chữa',
    ];

    // Màu nhãn Bootstrap cho từng trạng thái
    const MAU_TRANG_THAI = [
        self::TRONG => 'success',
        self::DANG_THUE => 'primary',
        self::DANG_SUA => 'warning',
    ];

    // Các diện tích (m²) cho chọn trong form thêm, sửa phòng
    const DANH_SACH_DIEN_TICH = [10, 12, 15, 18, 20, 22, 25, 28, 30, 35, 40, 45, 50];

    protected $fillable = [
        'ten_phong',
        'gia_thue',
        'dien_tich',
        'trang_thai',
    ];

    protected $attributes = [
        'trang_thai' => self::TRONG,
    ];

    protected function casts(): array
    {
        return [
            'gia_thue' => 'integer',
            'dien_tich' => 'decimal:2',
        ];
    }

    // Tên trạng thái hiển thị, ví dụ: "Còn trống"
    public function tenTrangThai(): string
    {
        return self::DANH_SACH_TRANG_THAI[$this->trang_thai] ?? $this->trang_thai;
    }

    // Màu nhãn của trạng thái, ví dụ: "success"
    public function mauTrangThai(): string
    {
        return self::MAU_TRANG_THAI[$this->trang_thai] ?? 'secondary';
    }

    // Phòng đã có hợp đồng chưa (dùng để chặn xóa phòng).
    // Bảng hop_dongs do phần Hợp đồng tạo, nối sang phòng bằng cột phong_id.
    // Khi bảng chưa được tạo thì coi như phòng chưa có hợp đồng nào.
    public function coHopDong(): bool
    {
        return Schema::hasTable('hop_dongs')
            && DB::table('hop_dongs')->where('phong_id', $this->id)->exists();
    }
}
