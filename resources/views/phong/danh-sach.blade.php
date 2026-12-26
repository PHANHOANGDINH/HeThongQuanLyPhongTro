@extends('layout')

@section('tieu_de', 'Danh sách phòng')

@section('noi_dung')
    <div class="d-flex align-items-center mb-3">
        <h1 class="h4 mb-0">Danh sách phòng</h1>
        <a href="{{ route('phong.them') }}" class="btn btn-primary ms-auto">
            <i class="bi bi-plus-lg"></i> Thêm phòng
        </a>
    </div>

    <div class="khung">
        {{-- Nút lọc theo trạng thái --}}
        <nav class="nav nav-pills loc-trang-thai mb-3">
            <a href="{{ route('phong.danh-sach') }}"
               class="nav-link {{ $trangThai === null ? 'active' : '' }}">
                Tất cả <span class="badge text-bg-light">{{ $tongSoPhong }}</span>
            </a>
            @foreach (App\Models\Phong::DANH_SACH_TRANG_THAI as $ma => $ten)
                <a href="{{ route('phong.danh-sach', ['trang_thai' => $ma]) }}"
                   class="nav-link {{ $trangThai === $ma ? 'active' : '' }}">
                    {{ $ten }} <span class="badge text-bg-light">{{ $soLuong[$ma] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        @if ($danhSachPhong->isEmpty())
            <div class="text-center text-secondary py-5">
                <i class="bi bi-door-closed bieu-tuong-lon"></i>
                <p class="mt-3 mb-0">Không có phòng nào.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên phòng</th>
                            <th class="text-end">Giá thuê (đ/tháng)</th>
                            <th class="text-end">Diện tích (m²)</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($danhSachPhong as $phong)
                            <tr>
                                <td>{{ $danhSachPhong->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $phong->ten_phong }}</td>
                                <td class="text-end">{{ number_format($phong->gia_thue, 0, ',', '.') }}</td>
                                <td class="text-end">{{ rtrim(rtrim(number_format($phong->dien_tich, 2, ',', '.'), '0'), ',') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $phong->mauTrangThai() }}">
                                        {{ $phong->tenTrangThai() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('phong.sua', $phong) }}"
                                       class="btn btn-outline-secondary btn-sm" title="Sửa">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $danhSachPhong->links() }}
            </div>
        @endif
    </div>
@endsection
