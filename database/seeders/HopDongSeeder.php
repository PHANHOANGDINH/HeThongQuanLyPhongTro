<?php

namespace Database\Seeders;

use App\Models\KhachThue;
use App\Models\Phong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HopDongSeeder extends Seeder
{
    // Hợp đồng mẫu: mỗi phòng đang thuê có 1 hợp đồng còn hiệu lực, thêm 1 hợp đồng đã kết thúc.
    // Bảng hop_dongs thuộc phần Hợp đồng (KAN-15); chưa có bảng thì bỏ qua.
    public function run(): void
    {
        if (!Schema::hasTable('hop_dongs')) {
            $this->command?->warn('Chưa có bảng hop_dongs, bỏ qua hợp đồng mẫu.');

            return;
        }

        // [tên phòng, CCCD khách, bắt đầu cách đây bao nhiêu tháng, thời hạn (tháng), trạng thái]
        $danhSach = [
            ['P101', '079200000101', 10, 12, 'hieu_luc'],
            ['P102', '036200000102', 8, 12, 'hieu_luc'],
            ['P104', '048200000103', 6, 12, 'hieu_luc'],
            ['P201', '001200000104', 5, 6, 'hieu_luc'],
            ['P202', '040200000105', 4, 12, 'hieu_luc'],
            ['P204', '034200000106', 3, 12, 'hieu_luc'],
            ['P301', '092200000107', 2, 6, 'hieu_luc'],
            ['P303', '075200000108', 1, 12, 'hieu_luc'],
            // Khách cũ đã trả phòng P103.
            ['P103', '051200000109', 14, 12, 'da_ket_thuc'],
        ];

        foreach ($danhSach as [$tenPhong, $cccd, $thangTruoc, $thoiHan, $trangThai]) {
            $phong = Phong::where('ten_phong', $tenPhong)->firstOrFail();
            $khachThue = KhachThue::where('cccd', $cccd)->firstOrFail();
            $ngayBatDau = now()->startOfMonth()->subMonths($thangTruoc);

            DB::table('hop_dongs')->updateOrInsert(
                ['phong_id' => $phong->id, 'khach_thue_id' => $khachThue->id],
                [
                    'ngay_bat_dau' => $ngayBatDau->toDateString(),
                    'ngay_ket_thuc' => $ngayBatDau->copy()->addMonths($thoiHan)->subDay()->toDateString(),
                    'gia_thue' => $phong->gia_thue,
                    'tien_coc' => $phong->gia_thue,
                    'trang_thai' => $trangThai,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
