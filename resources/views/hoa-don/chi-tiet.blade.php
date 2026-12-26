@extends('layout')

@section('tieu_de', 'Chi tiết hóa đơn')

@section('noi_dung')
    <div class="khung khung-hoa-don">
        <div class="text-center mb-4">
            <h1 class="h4 mb-1">Hóa đơn tiền phòng tháng {{ $hoaDon->tenThang() }}</h1>
            <p class="text-secondary mb-0">Mã hóa đơn: {{ $hoaDon->id }}</p>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div>Phòng: <strong>{{ $hoaDon->hopDong->phong->ten_phong }}</strong></div>
                <div>Khách thuê: <strong>{{ $hoaDon->hopDong->khachThue->ho_ten }}</strong></div>
                <div>Số điện thoại: {{ $hoaDon->hopDong->khachThue->so_dien_thoai }}</div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <div>Ngày lập: {{ $hoaDon->created_at?->format('d/m/Y') }}</div>
                <div>
                    Trạng thái:
                    <span class="badge text-bg-{{ $hoaDon->mauTrangThai() }}">{{ $hoaDon->tenTrangThai() }}</span>
                </div>
                @if ($hoaDon->daThu())
                    <div>Ngày thu: {{ $hoaDon->ngay_thu?->format('d/m/Y H:i') }}</div>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Khoản tiền</th>
                        <th class="text-end">Số cũ</th>
                        <th class="text-end">Số mới</th>
                        <th class="text-end">Sử dụng</th>
                        <th class="text-end">Đơn giá (đ)</th>
                        <th class="text-end">Thành tiền (đ)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5">Tiền phòng</td>
                        <td class="text-end">{{ number_format($hoaDon->tien_phong, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Tiền điện</td>
                        <td class="text-end">{{ $hoaDon->chi_so_dien_cu }}</td>
                        <td class="text-end">{{ $hoaDon->chi_so_dien_moi }}</td>
                        <td class="text-end">{{ $hoaDon->soDien() }} kWh</td>
                        <td class="text-end">{{ number_format($hoaDon->don_gia_dien, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($hoaDon->tienDien(), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Tiền nước</td>
                        <td class="text-end">{{ $hoaDon->chi_so_nuoc_cu }}</td>
                        <td class="text-end">{{ $hoaDon->chi_so_nuoc_moi }}</td>
                        <td class="text-end">{{ $hoaDon->soNuoc() }} m³</td>
                        <td class="text-end">{{ number_format($hoaDon->don_gia_nuoc, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($hoaDon->tienNuoc(), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5">Dịch vụ khác</td>
                        <td class="text-end">{{ number_format($hoaDon->tien_dich_vu, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="5">Tổng cộng</td>
                        <td class="text-end">{{ number_format($hoaDon->tong_tien, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2 d-print-none">
            <a href="{{ route('hoa-don.danh-sach') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Danh sách
            </a>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer"></i> In hóa đơn
            </button>
            @unless ($hoaDon->daThu())
                <form method="POST" action="{{ route('hoa-don.da-thu', $hoaDon) }}"
                      onsubmit="return confirm('Xác nhận đã thu đủ tiền hóa đơn này?')">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cash-coin"></i> Đã thu tiền
                    </button>
                </form>
            @endunless
        </div>
    </div>
@endsection
