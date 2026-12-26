<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HoaDon extends Model
{
    // Các trạng thái của hóa đơn
    const CHUA_THU = 'chua_thu';
    const DA_THU = 'da_thu';

    const DANH_SACH_TRANG_THAI = [
        self::CHUA_THU => 'Chưa thu',
        self::DA_THU => 'Đã thu',
    ];

    // Màu nhãn Bootstrap cho từng trạng thái
    const MAU_TRANG_THAI = [
        self::CHUA_THU => 'warning',
        self::DA_THU => 'success',
    ];

    // Đơn giá điền sẵn trong form, người lập sửa lại được
    const DON_GIA_DIEN = 3500;   // đồng / kWh
    const DON_GIA_NUOC = 15000;  // đồng / m³

    protected $fillable = [
        'hop_dong_id',
        'thang',
        'chi_so_dien_cu',
        'chi_so_dien_moi',
        'don_gia_dien',
        'chi_so_nuoc_cu',
        'chi_so_nuoc_moi',
        'don_gia_nuoc',
        'tien_phong',
        'tien_dich_vu',
        'tong_tien',
        'trang_thai',
        'ngay_thu',
    ];

    protected $attributes = [
        'trang_thai' => self::CHUA_THU,
    ];

    protected function casts(): array
    {
        return [
            'chi_so_dien_cu' => 'integer',
            'chi_so_dien_moi' => 'integer',
            'don_gia_dien' => 'integer',
            'chi_so_nuoc_cu' => 'integer',
            'chi_so_nuoc_moi' => 'integer',
            'don_gia_nuoc' => 'integer',
            'tien_phong' => 'integer',
            'tien_dich_vu' => 'integer',
            'tong_tien' => 'integer',
            'ngay_thu' => 'datetime',
        ];
    }

    // Hóa đơn thuộc về một hợp đồng.
    public function hopDong(): BelongsTo
    {
        return $this->belongsTo(HopDong::class);
    }

    public function soDien(): int
    {
        return $this->chi_so_dien_moi - $this->chi_so_dien_cu;
    }

    public function soNuoc(): int
    {
        return $this->chi_so_nuoc_moi - $this->chi_so_nuoc_cu;
    }

    public function tienDien(): int
    {
        return $this->soDien() * $this->don_gia_dien;
    }

    public function tienNuoc(): int
    {
        return $this->soNuoc() * $this->don_gia_nuoc;
    }

    // Tổng tiền = tiền phòng + tiền điện + tiền nước + dịch vụ khác.
    public function tinhTongTien(): int
    {
        return $this->tien_phong + $this->tienDien() + $this->tienNuoc() + $this->tien_dich_vu;
    }

    public function daThu(): bool
    {
        return $this->trang_thai === self::DA_THU;
    }

    // Tháng hiển thị, ví dụ: "12/2026"
    public function tenThang(): string
    {
        return substr($this->thang, 5, 2) . '/' . substr($this->thang, 0, 4);
    }

    // Tên trạng thái hiển thị, ví dụ: "Chưa thu"
    public function tenTrangThai(): string
    {
        return self::DANH_SACH_TRANG_THAI[$this->trang_thai] ?? $this->trang_thai;
    }

    // Màu nhãn của trạng thái, ví dụ: "warning"
    public function mauTrangThai(): string
    {
        return self::MAU_TRANG_THAI[$this->trang_thai] ?? 'secondary';
    }
}
