@extends('layout')

@section('tieu_de', 'Lập hợp đồng')

@section('noi_dung')
    <h1 class="h4 mb-3">Lập hợp đồng</h1>

    @if ($danhSachPhong->isEmpty())
        <div class="alert alert-warning">
            Hiện không còn phòng trống. <a href="{{ route('phong.danh-sach') }}">Xem danh sách phòng</a>
        </div>
    @endif

    @if ($danhSachKhach->isEmpty())
        <div class="alert alert-warning">
            Chưa có khách thuê nào. <a href="{{ route('khach-thue.them') }}">Thêm khách thuê</a>
        </div>
    @endif

    <div class="khung khung-form">
        <form method="POST" action="{{ route('hop-dong.luu') }}" novalidate>
            @csrf

            {{-- old() giữ lại dữ liệu đã nhập khi bị báo lỗi --}}
            <div class="mb-3">
                <label for="phong_id" class="form-label">Phòng còn trống <span class="text-danger">*</span></label>
                <select id="phong_id" name="phong_id" class="form-select @error('phong_id') is-invalid @enderror">
                    <option value="">-- Chọn phòng --</option>
                    @foreach ($danhSachPhong as $phong)
                        <option value="{{ $phong->id }}" @selected(old('phong_id') == $phong->id)>
                            {{ $phong->ten_phong }} - {{ number_format($phong->gia_thue, 0, ',', '.') }} đ/tháng
                        </option>
                    @endforeach
                </select>
                @error('phong_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="khach_thue_id" class="form-label">Khách thuê <span class="text-danger">*</span></label>
                <select id="khach_thue_id" name="khach_thue_id"
                        class="form-select @error('khach_thue_id') is-invalid @enderror">
                    <option value="">-- Chọn khách thuê --</option>
                    @foreach ($danhSachKhach as $khach)
                        <option value="{{ $khach->id }}" @selected(old('khach_thue_id') == $khach->id)>
                            {{ $khach->ho_ten }} - {{ $khach->so_dien_thoai }}
                        </option>
                    @endforeach
                </select>
                @error('khach_thue_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                    <input type="date" id="ngay_bat_dau" name="ngay_bat_dau"
                           class="form-control @error('ngay_bat_dau') is-invalid @enderror"
                           value="{{ old('ngay_bat_dau', now()->format('Y-m-d')) }}">
                    @error('ngay_bat_dau')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-sm-6 mb-3">
                    <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc <span class="text-danger">*</span></label>
                    <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc"
                           class="form-control @error('ngay_ket_thuc') is-invalid @enderror"
                           value="{{ old('ngay_ket_thuc') }}">
                    @error('ngay_ket_thuc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="tien_coc" class="form-label">Tiền cọc (đồng) <span class="text-danger">*</span></label>
                <input type="number" id="tien_coc" name="tien_coc" min="0" step="1000"
                       class="form-control @error('tien_coc') is-invalid @enderror"
                       value="{{ old('tien_coc') }}" placeholder="Ví dụ: 2500000, không cọc thì nhập 0">
                @error('tien_coc')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lập hợp đồng
                </button>
                <a href="{{ route('hop-dong.danh-sach') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection
