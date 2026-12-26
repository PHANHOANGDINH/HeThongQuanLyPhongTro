@extends('layout')

@section('tieu_de', 'Danh sách hợp đồng')

@section('noi_dung')
    <div class="d-flex align-items-center mb-3">
        <h1 class="h4 mb-0">Danh sách hợp đồng</h1>
        <a href="{{ route('hop-dong.them') }}" class="btn btn-primary ms-auto">
            <i class="bi bi-plus-lg"></i> Lập hợp đồng
        </a>
    </div>

    <div class="khung">
        @if ($danhSachHopDong->isEmpty())
            <div class="text-center text-secondary py-5">
                <i class="bi bi-file-earmark-text bieu-tuong-lon"></i>
                <p class="mt-3 mb-0">Chưa có hợp đồng nào.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Phòng</th>
                            <th>Khách thuê</th>
                            <th>Thời hạn</th>
                            <th class="text-end">Giá thuê (đ/tháng)</th>
                            <th class="text-end">Tiền cọc (đ)</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($danhSachHopDong as $hopDong)
                            <tr>
                                <td>{{ $danhSachHopDong->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $hopDong->phong->ten_phong }}</td>
                                <td>{{ $hopDong->khachThue->ho_ten }}</td>
                                <td>{{ $hopDong->ngay_bat_dau->format('d/m/Y') }} - {{ $hopDong->ngay_ket_thuc->format('d/m/Y') }}</td>
                                <td class="text-end">{{ number_format($hopDong->gia_thue, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($hopDong->tien_coc, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $hopDong->mauTrangThai() }}">
                                        {{ $hopDong->tenTrangThai() }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    @if ($hopDong->dangHieuLuc())
                                        <a href="{{ route('hoa-don.them', ['hop_dong_id' => $hopDong->id]) }}"
                                           class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-receipt"></i> Lập hóa đơn
                                        </a>
                                        <form method="POST" action="{{ route('hop-dong.ket-thuc', $hopDong) }}" class="d-inline"
                                              onsubmit="return confirm('Kết thúc hợp đồng này? Phòng sẽ trở lại còn trống. Hãy lập hóa đơn tháng cuối trước khi kết thúc.')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-x-circle"></i> Kết thúc
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $danhSachHopDong->links() }}
            </div>
        @endif
    </div>
@endsection
