<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
