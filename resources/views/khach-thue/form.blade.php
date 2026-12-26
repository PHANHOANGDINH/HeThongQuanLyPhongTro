@extends('layout')

{{-- Dùng chung cho thêm và sửa: khách chưa có trong database là đang thêm mới. --}}
@php($dangSua = $khachThue->exists)

@section('tieu_de', $dangSua ? 'Sửa khách thuê' : 'Thêm khách thuê')

@section('noi_dung')
    <h1 class="h4 mb-3">{{ $dangSua ? "Sửa khách {$khachThue->ho_ten}" : 'Thêm khách thuê' }}</h1>

    <div class="khung khung-form">
        <form method="POST" novalidate
              action="{{ $dangSua ? route('khach-thue.cap-nhat', $khachThue) : route('khach-thue.luu') }}">
            @csrf
            @if ($dangSua)
                @method('PUT')
            @endif

            {{-- old() giữ lại dữ liệu đã nhập khi bị báo lỗi --}}
            <div class="mb-3">
                <label for="ho_ten" class="form-label">Họ tên <span class="text-danger">*</span></label>
                <input type="text" id="ho_ten" name="ho_ten" maxlength="100"
                       class="form-control @error('ho_ten') is-invalid @enderror"
                       value="{{ old('ho_ten', $khachThue->ho_ten) }}" placeholder="Ví dụ: Nguyễn Văn An" autofocus>
                @error('ho_ten')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="so_dien_thoai" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="tel" id="so_dien_thoai" name="so_dien_thoai" maxlength="15" inputmode="numeric"
                           class="form-control @error('so_dien_thoai') is-invalid @enderror"
                           value="{{ old('so_dien_thoai', $khachThue->so_dien_thoai) }}" placeholder="10 số, ví dụ: 0901234567">
                    @error('so_dien_thoai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-sm-6 mb-3">
                    <label for="cccd" class="form-label">CCCD <span class="text-danger">*</span></label>
                    <input type="text" id="cccd" name="cccd" maxlength="15" inputmode="numeric"
                           class="form-control @error('cccd') is-invalid @enderror"
                           value="{{ old('cccd', $khachThue->cccd) }}" placeholder="12 số">
                    @error('cccd')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="que_quan" class="form-label">Quê quán <span class="text-danger">*</span></label>
                <input type="text" id="que_quan" name="que_quan" maxlength="255"
                       class="form-control @error('que_quan') is-invalid @enderror"
                       value="{{ old('que_quan', $khachThue->que_quan) }}" placeholder="Ví dụ: Hà Nội">
                @error('que_quan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> {{ $dangSua ? 'Lưu thay đổi' : 'Thêm khách' }}
                </button>
                <a href="{{ route('khach-thue.danh-sach') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection
