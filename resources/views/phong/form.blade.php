@extends('layout')

{{-- Dùng chung cho thêm và sửa: phòng chưa có trong database là đang thêm mới. --}}
@php($dangSua = $phong->exists)

@section('tieu_de', $dangSua ? 'Sửa phòng' : 'Thêm phòng')

@section('noi_dung')
    <h1 class="h4 mb-3">{{ $dangSua ? "Sửa phòng {$phong->ten_phong}" : 'Thêm phòng' }}</h1>

    <div class="khung khung-form">
        <form method="POST" action="{{ $dangSua ? route('phong.cap-nhat', $phong) : route('phong.luu') }}" novalidate>
            @csrf
            @if ($dangSua)
                @method('PUT')
            @endif

            {{-- old() giữ lại dữ liệu đã nhập khi bị báo lỗi --}}
            <div class="mb-3">
                <label for="ten_phong" class="form-label">Tên phòng <span class="text-danger">*</span></label>
                <input type="text" id="ten_phong" name="ten_phong" maxlength="50"
                       class="form-control @error('ten_phong') is-invalid @enderror"
                       value="{{ old('ten_phong', $phong->ten_phong) }}" placeholder="Ví dụ: P101" autofocus>
                @error('ten_phong')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="gia_thue" class="form-label">Giá thuê (đồng/tháng) <span class="text-danger">*</span></label>
                    <input type="number" id="gia_thue" name="gia_thue" min="0" step="1000"
                           class="form-control @error('gia_thue') is-invalid @enderror"
                           value="{{ old('gia_thue', $phong->gia_thue) }}" placeholder="Ví dụ: 2500000">
                    @error('gia_thue')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-sm-6 mb-3">
                    <label for="dien_tich" class="form-label">Diện tích (m²) <span class="text-danger">*</span></label>
                    <select id="dien_tich" name="dien_tich"
                            class="form-select @error('dien_tich') is-invalid @enderror">
                        <option value="">-- Chọn diện tích --</option>
                        @foreach ($danhSachDienTich as $dienTich)
                            <option value="{{ $dienTich }}"
                                    @selected(old('dien_tich', $phong->dien_tich) !== null && (float) old('dien_tich', $phong->dien_tich) == $dienTich)>
                                {{ str_replace('.', ',', $dienTich) }} m²
                            </option>
                        @endforeach
                    </select>
                    @error('dien_tich')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="trang_thai" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                <select id="trang_thai" name="trang_thai"
                        class="form-select @error('trang_thai') is-invalid @enderror">
                    @foreach (App\Models\Phong::DANH_SACH_TRANG_THAI as $ma => $ten)
                        <option value="{{ $ma }}" @selected(old('trang_thai', $phong->trang_thai) === $ma)>
                            {{ $ten }}
                        </option>
                    @endforeach
                </select>
                @error('trang_thai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> {{ $dangSua ? 'Lưu thay đổi' : 'Thêm phòng' }}
                </button>
                <a href="{{ route('phong.danh-sach') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection
