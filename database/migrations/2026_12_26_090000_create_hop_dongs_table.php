<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tạo bảng hợp đồng: phòng nào, khách nào thuê, thời hạn, giá thuê, tiền cọc, trạng thái.
    public function up(): void
    {
        Schema::create('hop_dongs', function (Blueprint $table) {
            $table->id();
            // Phòng, khách đã có hợp đồng thì database không cho xóa.
            $table->foreignId('phong_id')->constrained('phongs')->restrictOnDelete();
            $table->foreignId('khach_thue_id')->constrained('khach_thues')->restrictOnDelete();
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->unsignedInteger('gia_thue');           // đồng / tháng, chốt lúc ký hợp đồng
            $table->unsignedInteger('tien_coc')->default(0);
            $table->string('trang_thai', 20)->default('hieu_luc'); // hieu_luc | da_ket_thuc
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hop_dongs');
    }
};
