<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tạo bảng phòng: tên phòng không trùng, giá thuê, diện tích, trạng thái.
    public function up(): void
    {
        Schema::create('phongs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_phong', 50)->unique();
            $table->unsignedInteger('gia_thue');           // đồng / tháng
            $table->decimal('dien_tich', 6, 2);            // m²
            $table->string('trang_thai', 20)->default('trong'); // trong | dang_thue | dang_sua
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phongs');
    }
};
