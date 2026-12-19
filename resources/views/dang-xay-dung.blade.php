@extends('layout')

@section('tieu_de', 'Đang xây dựng')

@section('noi_dung')
    <div class="khung text-center py-5">
        <i class="bi bi-cone-striped bieu-tuong-lon"></i>
        <h1 class="h4 mt-3">Chức năng đang được xây dựng</h1>
        <p class="text-secondary">Trang này sẽ được hoàn thiện trong các phần việc tiếp theo.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Về trang tổng quan
        </a>
    </div>
@endsection
