<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('tieu_de') - Quản lý phòng trọ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    @php
        // Danh sách mục menu: đường dẫn, mẫu để nhận biết trang đang mở, icon và tên hiển thị.
        $menu = [
            ['duong_dan' => '/', 'mau' => '/', 'icon' => 'bi-speedometer2', 'ten' => 'Tổng quan'],
            ['duong_dan' => '/phong', 'mau' => 'phong*', 'icon' => 'bi-door-closed', 'ten' => 'Phòng'],
            ['duong_dan' => '/khach-thue', 'mau' => 'khach-thue*', 'icon' => 'bi-people', 'ten' => 'Khách thuê'],
            ['duong_dan' => '/hop-dong', 'mau' => 'hop-dong*', 'icon' => 'bi-file-earmark-text', 'ten' => 'Hợp đồng'],
            ['duong_dan' => '/hoa-don', 'mau' => 'hoa-don*', 'icon' => 'bi-receipt', 'ten' => 'Hóa đơn'],
        ];
    @endphp

    <div class="d-flex">
        <aside class="thanh-ben">
            <div class="thuong-hieu d-none d-lg-flex">
                <i class="bi bi-house-door-fill"></i> Phòng trọ
            </div>

            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="menuTrai">
                <div class="offcanvas-header">
                    <div class="thuong-hieu p-0">
                        <i class="bi bi-house-door-fill"></i> Phòng trọ
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#menuTrai" aria-label="Đóng"></button>
                </div>
                <div class="offcanvas-body">
                    <nav class="nav flex-column w-100 menu-trai">
                        @foreach ($menu as $muc)
                            <a href="{{ url($muc['duong_dan']) }}"
                               class="nav-link {{ request()->is($muc['mau']) ? 'active' : '' }}">
                                <i class="bi {{ $muc['icon'] }}"></i> {{ $muc['ten'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </aside>

        <div class="noi-dung-chinh">
            <header class="thanh-tren">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#menuTrai" aria-label="Mở menu">
                    <i class="bi bi-list"></i>
                </button>

                <span class="ms-auto me-3">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('dang-xuat') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Đăng xuất
                    </button>
                </form>
            </header>

            <main class="p-3 p-lg-4">
                @include('thong-bao')
                @yield('noi_dung')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
