<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KhachThue extends Model
{
    protected $fillable = [
        'ho_ten',
        'so_dien_thoai',
        'cccd',
        'que_quan',
    ];

    // Khách đã có hợp đồng chưa (dùng để chặn xóa khách).
    // Bảng hop_dongs do phần Hợp đồng tạo, nối sang khách thuê bằng cột khach_thue_id.
    // Khi bảng chưa được tạo thì coi như khách chưa có hợp đồng nào.
    public function coHopDong(): bool
    {
        return Schema::hasTable('hop_dongs')
            && DB::table('hop_dongs')->where('khach_thue_id', $this->id)->exists();
    }
}
