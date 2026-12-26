<?php

// Thông báo lỗi nhập liệu tiếng Việt. Luật nào không có ở đây sẽ dùng bản tiếng Anh.
return [
    'required' => ':attribute không được để trống.',
    'email' => ':attribute không đúng định dạng email.',
    'string' => ':attribute phải là chuỗi ký tự.',
    'integer' => ':attribute phải là số nguyên.',
    'numeric' => ':attribute phải là số.',
    'date' => ':attribute không phải là ngày hợp lệ.',
    'date_format' => ':attribute không đúng định dạng.',
    'after' => ':attribute phải sau ngày :date.',
    'after_or_equal' => ':attribute phải từ ngày :date trở đi.',
    'unique' => ':attribute đã tồn tại.',
    'exists' => ':attribute không tồn tại.',
    'in' => ':attribute không hợp lệ.',
    'digits' => ':attribute phải gồm đúng :digits chữ số.',
    'regex' => ':attribute không đúng định dạng.',
    'confirmed' => ':attribute xác nhận không khớp.',

    'min' => [
        'numeric' => ':attribute phải lớn hơn hoặc bằng :min.',
        'string' => ':attribute phải có ít nhất :min ký tự.',
        'array' => ':attribute phải có ít nhất :min phần tử.',
        'file' => ':attribute phải có dung lượng ít nhất :min KB.',
    ],

    'max' => [
        'numeric' => ':attribute không được lớn hơn :max.',
        'string' => ':attribute không được dài quá :max ký tự.',
        'array' => ':attribute không được có quá :max phần tử.',
        'file' => ':attribute không được lớn hơn :max KB.',
    ],

    // Tên tiếng Việt của các ô nhập liệu, hiển thị thay cho :attribute.
    'attributes' => [
        'email' => 'Email',
        'mat_khau' => 'Mật khẩu',
        'ten_phong' => 'Tên phòng',
        'gia_thue' => 'Giá thuê',
        'dien_tich' => 'Diện tích',
        'trang_thai' => 'Trạng thái',
        'ho_ten' => 'Họ tên',
        'so_dien_thoai' => 'Số điện thoại',
        'cccd' => 'CCCD',
        'que_quan' => 'Quê quán',
        'phong_id' => 'Phòng',
        'khach_thue_id' => 'Khách thuê',
        'ngay_bat_dau' => 'Ngày bắt đầu',
        'ngay_ket_thuc' => 'Ngày kết thúc',
        'tien_coc' => 'Tiền cọc',
        'hop_dong_id' => 'Hợp đồng',
        'thang' => 'Tháng',
        'chi_so_dien_cu' => 'Chỉ số điện cũ',
        'chi_so_dien_moi' => 'Chỉ số điện mới',
        'don_gia_dien' => 'Đơn giá điện',
        'chi_so_nuoc_cu' => 'Chỉ số nước cũ',
        'chi_so_nuoc_moi' => 'Chỉ số nước mới',
        'don_gia_nuoc' => 'Đơn giá nước',
        'tien_dich_vu' => 'Tiền dịch vụ khác',
    ],
];
