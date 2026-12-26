<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tạo bảng hóa đơn: hợp đồng nào, tháng nào, chỉ số điện nước, các khoản tiền, trạng thái thu.
    public function up(): void
    {
        Schema::create('hoa_dons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hop_dong_id')->constrained('hop_dongs')->restrictOnDelete();
            $table->char('thang', 7);                      // dạng năm-tháng, ví dụ 2026-12
            $table->unsignedInteger('chi_so_dien_cu');     // kWh
            $table->unsignedInteger('chi_so_dien_moi');
            $table->unsignedInteger('don_gia_dien');       // đồng / kWh
            $table->unsignedInteger('chi_so_nuoc_cu');     // m³
            $table->unsignedInteger('chi_so_nuoc_moi');
            $table->unsignedInteger('don_gia_nuoc');       // đồng / m³
            $table->unsignedInteger('tien_phong');
            $table->unsignedInteger('tien_dich_vu')->default(0);
            $table->unsignedBigInteger('tong_tien');
            $table->string('trang_thai', 20)->default('chua_thu'); // chua_thu | da_thu
            $table->dateTime('ngay_thu')->nullable();
            $table->timestamps();

            // Mỗi hợp đồng chỉ có 1 hóa đơn mỗi tháng.
            $table->unique(['hop_dong_id', 'thang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hoa_dons');
    }
};
