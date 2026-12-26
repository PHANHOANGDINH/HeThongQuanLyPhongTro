<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HopDong extends Model
{
    // Các trạng thái của hợp đồng
    const HIEU_LUC = 'hieu_luc';
    const DA_KET_THUC = 'da_ket_thuc';

    const DANH_SACH_TRANG_THAI = [
        self::HIEU_LUC => 'Đang hiệu lực',
        self::DA_KET_THUC => 'Đã kết thúc',
    ];

    // Màu nhãn Bootstrap cho từng trạng thái
    const MAU_TRANG_THAI = [
        self::HIEU_LUC => 'success',
        self::DA_KET_THUC => 'secondary',
    ];

    protected $fillable = [
        'phong_id',
        'khach_thue_id',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'gia_thue',
        'tien_coc',
        'trang_thai',
    ];

    protected $attributes = [
        'trang_thai' => self::HIEU_LUC,
    ];

    protected function casts(): array
    {
        return [
            'ngay_bat_dau' => 'date',
            'ngay_ket_thuc' => 'date',
            'gia_thue' => 'integer',
            'tien_coc' => 'integer',
        ];
    }

    // Hợp đồng thuộc về một phòng.
    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class);
    }

    // Hợp đồng thuộc về một khách thuê.
    public function khachThue(): BelongsTo
    {
        return $this->belongsTo(KhachThue::class);
    }

    // Một hợp đồng có nhiều hóa đơn, mỗi tháng một cái.
    public function hoaDons(): HasMany
    {
        return $this->hasMany(HoaDon::class);
    }

    public function dangHieuLuc(): bool
    {
        return $this->trang_thai === self::HIEU_LUC;
    }

    // Tên trạng thái hiển thị, ví dụ: "Đang hiệu lực"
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
