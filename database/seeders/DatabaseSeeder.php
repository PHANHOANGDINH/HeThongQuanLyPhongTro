<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Tạo tài khoản quản trị để đăng nhập (chạy lại nhiều lần không bị trùng).
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Quản trị viên', 'password' => '123456']
        );
    }
}
