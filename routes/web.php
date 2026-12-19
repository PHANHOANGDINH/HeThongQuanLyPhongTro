<?php

use App\Http\Controllers\TrangChuController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Đường dẫn chưa có trang thì hiện "Chức năng đang được xây dựng" thay cho lỗi 404.
    Route::fallback([TrangChuController::class, 'dangXayDung']);
});
