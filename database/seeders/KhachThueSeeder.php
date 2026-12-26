<?php

namespace Database\Seeders;

use App\Models\KhachThue;
use Illuminate\Database\Seeder;

class KhachThueSeeder extends Seeder
{
    // 12 khách thuê mẫu (thông tin giả để demo), nhiều hơn 1 trang để xem phân trang.
    public function run(): void
    {
        // [họ tên, số điện thoại, CCCD, quê quán]
        $danhSach = [
            ['Nguyễn Văn An', '0901234501', '079200000101', 'TP. Hồ Chí Minh'],
            ['Trần Thị Bình', '0912345602', '036200000102', 'Nam Định'],
            ['Lê Hoàng Cường', '0923456703', '048200000103', 'Đà Nẵng'],
            ['Phạm Thu Dung', '0934567804', '001200000104', 'Hà Nội'],
            ['Hoàng Minh Đức', '0945678905', '040200000105', 'Nghệ An'],
            ['Vũ Thị Hoa', '0356789006', '034200000106', 'Thái Bình'],
            ['Đặng Quốc Huy', '0367890107', '092200000107', 'Cần Thơ'],
            ['Bùi Ngọc Lan', '0378901208', '075200000108', 'Đồng Nai'],
            ['Đỗ Thanh Long', '0389012309', '051200000109', 'Quảng Ngãi'],
            ['Ngô Thị Mai', '0790123410', '066200000110', 'Đắk Lắk'],
            ['Phan Văn Nam', '0801234511', '087200000111', 'Đồng Tháp'],
            ['Trương Mỹ Linh', '0812345612', '082200000112', 'Tiền Giang'],
        ];

        foreach ($danhSach as [$hoTen, $soDienThoai, $cccd, $queQuan]) {
            KhachThue::updateOrCreate(
                ['cccd' => $cccd],
                ['ho_ten' => $hoTen, 'so_dien_thoai' => $soDienThoai, 'que_quan' => $queQuan]
            );
        }
    }
}
