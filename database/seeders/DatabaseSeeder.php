<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Tạo dữ liệu mẫu để demo. Chạy lại nhiều lần không bị trùng: php artisan db:seed
    public function run(): void
    {
        // Tài khoản quản trị để đăng nhập.
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Quản trị viên', 'password' => '123456']
        );

        $this->call([
            PhongSeeder::class,
            KhachThueSeeder::class,
            HopDongSeeder::class,
            // Phát: thêm HoaDonSeeder::class ở đây khi có bảng hóa đơn.
        ]);
    }
}
