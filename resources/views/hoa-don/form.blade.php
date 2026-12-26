@extends('layout')

@section('tieu_de', 'Lập hóa đơn')

@section('noi_dung')
    <h1 class="h4 mb-3">Lập hóa đơn</h1>

    @if ($danhSachHopDong->isEmpty())
        <div class="alert alert-warning">
            Chưa có hợp đồng nào đang hiệu lực. <a href="{{ route('hop-dong.them') }}">Lập hợp đồng</a>
        </div>
    @endif

    <div class="khung khung-form">
        {{-- Bước 1: chọn hợp đồng, trang tải lại để lấy chỉ số cũ --}}
        <form method="GET" action="{{ route('hoa-don.them') }}" class="mb-4">
            <label for="chon_hop_dong" class="form-label">Hợp đồng <span class="text-danger">*</span></label>
            <div class="input-group">
                <select id="chon_hop_dong" name="hop_dong_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Chọn phòng và khách thuê --</option>
                    @foreach ($danhSachHopDong as $muc)
                        <option value="{{ $muc->id }}" @selected($hopDong?->id === $muc->id)>
                            {{ $muc->phong->ten_phong }} - {{ $muc->khachThue->ho_ten }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-secondary">Chọn</button>
            </div>
        </form>

        {{-- Bước 2: nhập chỉ số mới --}}
        @if ($hopDong)
            <form method="POST" action="{{ route('hoa-don.luu') }}" novalidate>
                @csrf
                <input type="hidden" name="hop_dong_id" value="{{ $hopDong->id }}">

                <p>Tiền phòng: <strong>{{ number_format($hopDong->gia_thue, 0, ',', '.') }} đ/tháng</strong></p>

                <p class="text-secondary">
                    @if ($hoaDonTruoc)
                        Chỉ số cũ lấy từ hóa đơn tháng {{ $hoaDonTruoc->tenThang() }} của phòng.
                    @else
                        Phòng chưa có hóa đơn nào, hãy nhập chỉ số đang có trên đồng hồ lúc khách vào ở.
                    @endif
                </p>

                <div class="mb-3">
                    <label for="thang" class="form-label">Tháng <span class="text-danger">*</span></label>
                    <input type="month" id="thang" name="thang" max="{{ now()->format('Y-m') }}"
                           class="form-control @error('thang') is-invalid @enderror"
                           value="{{ old('thang', now()->format('Y-m')) }}" placeholder="Ví dụ: 2026-12">
                    @error('thang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Điện và nước có các ô giống nhau nên dùng chung một vòng lặp --}}
                @foreach ([
                    ['ma' => 'dien', 'ten' => 'điện', 'don_vi' => 'kWh', 'don_gia' => App\Models\HoaDon::DON_GIA_DIEN],
                    ['ma' => 'nuoc', 'ten' => 'nước', 'don_vi' => 'm³', 'don_gia' => App\Models\HoaDon::DON_GIA_NUOC],
                ] as $loai)
                    @php
                        $oCu = "chi_so_{$loai['ma']}_cu";
                        $oMoi = "chi_so_{$loai['ma']}_moi";
                        $oGia = "don_gia_{$loai['ma']}";
                    @endphp
                    <div class="row">
                        <div class="col-sm-4 mb-3">
                            <label for="{{ $oCu }}" class="form-label">Số {{ $loai['ten'] }} cũ ({{ $loai['don_vi'] }})</label>
                            <input type="number" id="{{ $oCu }}" name="{{ $oCu }}" min="0"
                                   class="form-control @error($oCu) is-invalid @enderror"
                                   value="{{ $hoaDonTruoc ? $hoaDonTruoc->$oMoi : old($oCu, 0) }}"
                                   @readonly($hoaDonTruoc)>
                            @error($oCu)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="{{ $oMoi }}" class="form-label">Số {{ $loai['ten'] }} mới <span class="text-danger">*</span></label>
                            <input type="number" id="{{ $oMoi }}" name="{{ $oMoi }}" min="0"
                                   class="form-control @error($oMoi) is-invalid @enderror"
                                   value="{{ old($oMoi) }}">
                            @error($oMoi)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="{{ $oGia }}" class="form-label">Đơn giá (đ/{{ $loai['don_vi'] }})</label>
                            <input type="number" id="{{ $oGia }}" name="{{ $oGia }}" min="0"
                                   class="form-control @error($oGia) is-invalid @enderror"
                                   value="{{ old($oGia, $loai['don_gia']) }}">
                            @error($oGia)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endforeach

                <div class="mb-4">
                    <label for="tien_dich_vu" class="form-label">Dịch vụ khác (đồng): rác, mạng, gửi xe...</label>
                    <input type="number" id="tien_dich_vu" name="tien_dich_vu" min="0"
                           class="form-control @error('tien_dich_vu') is-invalid @enderror"
                           value="{{ old('tien_dich_vu', 0) }}">
                    @error('tien_dich_vu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Lập hóa đơn
                    </button>
                    <a href="{{ route('hoa-don.danh-sach') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        @endif
    </div>
@endsection
