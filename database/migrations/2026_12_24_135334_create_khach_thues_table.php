<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tạo bảng khách thuê: họ tên, số điện thoại, CCCD không trùng, quê quán.
    public function up(): void
    {
        Schema::create('khach_thues', function (Blueprint $table) {
            $table->id();
            $table->string('ho_ten', 100);
            $table->string('so_dien_thoai', 15);
            $table->string('cccd', 12)->unique();   // căn cước công dân 12 số
            $table->string('que_quan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khach_thues');
    }
};
