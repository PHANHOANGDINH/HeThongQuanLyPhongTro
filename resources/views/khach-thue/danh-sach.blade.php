@extends('layout')

@section('tieu_de', 'Danh sách khách thuê')

@section('noi_dung')
    <div class="d-flex align-items-center mb-3">
        <h1 class="h4 mb-0">Danh sách khách thuê</h1>
        <a href="{{ route('khach-thue.them') }}" class="btn btn-primary ms-auto">
            <i class="bi bi-plus-lg"></i> Thêm khách
        </a>
    </div>

    <div class="khung">
        {{-- Ô tìm kiếm theo họ tên hoặc số điện thoại --}}
        <form method="GET" action="{{ route('khach-thue.danh-sach') }}" class="o-tim-kiem mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="tu_khoa" class="form-control" value="{{ $tuKhoa }}"
                       placeholder="Tìm theo họ tên hoặc số điện thoại">
                <button type="submit" class="btn btn-primary">Tìm</button>
            </div>
        </form>

        @if ($tuKhoa !== '')
            <p class="text-secondary">
                Tìm thấy {{ $danhSachKhach->total() }} khách với từ khóa "<strong>{{ $tuKhoa }}</strong>".
                <a href="{{ route('khach-thue.danh-sach') }}">Xóa tìm kiếm</a>
            </p>
        @endif

        @if ($danhSachKhach->isEmpty())
            <div class="text-center text-secondary py-5">
                <i class="bi bi-people bieu-tuong-lon"></i>
                <p class="mt-3 mb-0">{{ $tuKhoa !== '' ? 'Không tìm thấy khách thuê nào.' : 'Chưa có khách thuê nào.' }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>CCCD</th>
                            <th>Quê quán</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($danhSachKhach as $khach)
                            <tr>
                                <td>{{ $danhSachKhach->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $khach->ho_ten }}</td>
                                <td>{{ $khach->so_dien_thoai }}</td>
                                <td>{{ $khach->cccd }}</td>
                                <td>{{ $khach->que_quan }}</td>
                                <td class="text-end">
                                    <a href="{{ route('khach-thue.sua', $khach) }}"
                                       class="btn btn-outline-secondary btn-sm" title="Sửa">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    {{-- Bấm Xóa thì mở hộp hỏi lại, chưa xóa ngay --}}
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#hopXoaKhach"
                                            data-ten="{{ $khach->ho_ten }}"
                                            data-duong-dan="{{ route('khach-thue.xoa', $khach) }}">
                                        <i class="bi bi-trash"></i> Xóa
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $danhSachKhach->links() }}
            </div>
        @endif
    </div>

    {{-- Hộp hỏi lại trước khi xóa khách thuê --}}
    <div class="modal fade" id="hopXoaKhach" tabindex="-1" aria-labelledby="tieuDeXoaKhach" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content" id="formXoaKhach">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h2 class="modal-title h5" id="tieuDeXoaKhach">Xóa khách thuê</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    Bạn có chắc muốn xóa khách <strong id="tenKhachXoa"></strong>? Không thể hoàn tác sau khi xóa.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Xóa khách
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Khi hộp hỏi lại mở ra: điền tên khách và đường dẫn xóa của khách vừa bấm.
        document.getElementById('hopXoaKhach').addEventListener('show.bs.modal', function (suKien) {
            const nut = suKien.relatedTarget;
            document.getElementById('tenKhachXoa').textContent = nut.dataset.ten;
            document.getElementById('formXoaKhach').action = nut.dataset.duongDan;
        });
    </script>
@endsection
