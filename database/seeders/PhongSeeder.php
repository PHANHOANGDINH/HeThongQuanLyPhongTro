<?php

namespace Database\Seeders;

use App\Models\Phong;
use Illuminate\Database\Seeder;

class PhongSeeder extends Seeder
{
    // 15 phòng ở 3 tầng, đủ 3 trạng thái và nhiều hơn 1 trang để xem phân trang.
    public function run(): void
    {
        // Tên phòng => [giá thuê, diện tích, trạng thái]
        $danhSach = [
            'P101' => [2500000, 20, Phong::DANG_THUE],
            'P102' => [2500000, 20, Phong::DANG_THUE],
            'P103' => [2800000, 22, Phong::TRONG],
            'P104' => [3200000, 25, Phong::DANG_THUE],
            'P105' => [2000000, 15, Phong::DANG_SUA],
            'P201' => [2500000, 20, Phong::DANG_THUE],
            'P202' => [2800000, 22, Phong::DANG_THUE],
            'P203' => [2800000, 22, Phong::TRONG],
            'P204' => [3500000, 28, Phong::DANG_THUE],
            'P205' => [2000000, 15, Phong::TRONG],
            'P301' => [3000000, 25, Phong::DANG_THUE],
            'P302' => [3000000, 25, Phong::TRONG],
            'P303' => [4000000, 30, Phong::DANG_THUE],
            'P304' => [4500000, 35, Phong::DANG_SUA],
            'P305' => [1800000, 12, Phong::TRONG],
        ];

        foreach ($danhSach as $tenPhong => [$giaThue, $dienTich, $trangThai]) {
            Phong::updateOrCreate(
                ['ten_phong' => $tenPhong],
                ['gia_thue' => $giaThue, 'dien_tich' => $dienTich, 'trang_thai' => $trangThai]
            );
        }
    }
}
