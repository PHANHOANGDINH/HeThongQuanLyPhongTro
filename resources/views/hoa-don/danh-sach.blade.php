@extends('layout')

@section('tieu_de', 'Danh sách hóa đơn')

@section('noi_dung')
    <div class="d-flex align-items-center mb-3">
        <h1 class="h4 mb-0">Danh sách hóa đơn</h1>
        <a href="{{ route('hoa-don.them') }}" class="btn btn-primary ms-auto">
            <i class="bi bi-plus-lg"></i> Lập hóa đơn
        </a>
    </div>

    <div class="khung">
        {{-- Lọc theo tháng --}}
        <form method="GET" action="{{ route('hoa-don.danh-sach') }}" class="o-tim-kiem mb-3">
            <div class="input-group">
                <label for="thang" class="input-group-text">Tháng</label>
                <input type="month" id="thang" name="thang" class="form-control" value="{{ $thang }}"
                       placeholder="Ví dụ: 2026-12">
                <button type="submit" class="btn btn-primary">Lọc</button>
                @if ($thang)
                    <a href="{{ route('hoa-don.danh-sach') }}" class="btn btn-outline-secondary">Tất cả</a>
                @endif
            </div>
        </form>

        @if ($danhSachHoaDon->isEmpty())
            <div class="text-center text-secondary py-5">
                <i class="bi bi-receipt bieu-tuong-lon"></i>
                <p class="mt-3 mb-0">{{ $thang ? 'Tháng này chưa có hóa đơn nào.' : 'Chưa có hóa đơn nào.' }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tháng</th>
                            <th>Phòng</th>
                            <th>Khách thuê</th>
                            <th class="text-end">Tổng tiền (đ)</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($danhSachHoaDon as $hoaDon)
                            <tr>
                                <td>{{ $danhSachHoaDon->firstItem() + $loop->index }}</td>
                                <td>{{ $hoaDon->tenThang() }}</td>
                                <td class="fw-semibold">{{ $hoaDon->hopDong->phong->ten_phong }}</td>
                                <td>{{ $hoaDon->hopDong->khachThue->ho_ten }}</td>
                                <td class="text-end">{{ number_format($hoaDon->tong_tien, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $hoaDon->mauTrangThai() }}">
                                        {{ $hoaDon->tenTrangThai() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('hoa-don.chi-tiet', $hoaDon) }}"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye"></i> Xem
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $danhSachHoaDon->links() }}
            </div>
        @endif
    </div>
@endsection
