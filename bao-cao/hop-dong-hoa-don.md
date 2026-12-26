# Phần hợp đồng và hóa đơn

Người thực hiện: Huỳnh Dương Tấn Phát

Phần này quản lý việc cho thuê phòng từ lúc ký hợp đồng đến lúc thu tiền hằng tháng. Dữ liệu phòng và khách thuê lấy từ phần quản lý phòng và khách thuê.

## 1. Cơ sở dữ liệu

### Bảng `hop_dongs`

| Cột | Ý nghĩa |
|---|---|
| `phong_id` | Khóa ngoại đến bảng `phongs` |
| `khach_thue_id` | Khóa ngoại đến bảng `khach_thues` |
| `ngay_bat_dau`, `ngay_ket_thuc` | Thời hạn hợp đồng |
| `gia_thue` | Giá thuê chốt lúc ký; phòng đổi giá sau này không ảnh hưởng hợp đồng cũ |
| `tien_coc` | Tiền cọc |
| `trang_thai` | `hieu_luc` hoặc `da_ket_thuc` |

### Bảng `hoa_dons`

| Cột | Ý nghĩa |
|---|---|
| `hop_dong_id` | Khóa ngoại đến bảng `hop_dongs` |
| `thang` | Tháng tính tiền, dạng năm-tháng, ví dụ `2026-12` |
| `chi_so_dien_cu`, `chi_so_dien_moi`, `don_gia_dien` | Chỉ số và đơn giá điện |
| `chi_so_nuoc_cu`, `chi_so_nuoc_moi`, `don_gia_nuoc` | Chỉ số và đơn giá nước |
| `tien_phong`, `tien_dich_vu`, `tong_tien` | Các khoản tiền |
| `trang_thai`, `ngay_thu` | `chua_thu` hoặc `da_thu`, và thời điểm thu |

Quan hệ: một phòng có nhiều hợp đồng theo thời gian, một khách có thể có nhiều hợp đồng, một hợp đồng có nhiều hóa đơn. Cặp `hop_dong_id` và `thang` là duy nhất nên mỗi hợp đồng chỉ có một hóa đơn mỗi tháng. Các khóa ngoại đều chặn xóa, vì vậy không thể xóa phòng hoặc khách đã có hợp đồng.

## 2. Chức năng hợp đồng

### Danh sách hợp đồng

Hiện phòng, khách thuê, thời hạn, giá thuê, tiền cọc và trạng thái, mỗi trang 10 hợp đồng.

![Danh sách hợp đồng](anh/danh-sach-hop-dong.png)

### Lập hợp đồng

Ô chọn phòng chỉ liệt kê phòng còn trống. Khi lưu, hệ thống kiểm tra lại phòng còn trống không, tạo hợp đồng rồi chuyển phòng sang "Đang thuê". Ngày kết thúc phải sau ngày bắt đầu.

![Lập hợp đồng](anh/lap-hop-dong.png)

### Kết thúc hợp đồng

Sau khi người dùng xác nhận, hợp đồng chuyển sang "Đã kết thúc" và phòng trở lại "Còn trống". Hợp đồng cũ vẫn được giữ để tra cứu.

Lập và kết thúc hợp đồng đều thay đổi hai bảng cùng lúc nên được đặt trong transaction: nếu một bước lỗi thì cả hai bước đều bị hủy, không xảy ra trường hợp có hợp đồng mà phòng vẫn ghi còn trống.

## 3. Chức năng hóa đơn

### Lập hóa đơn

Người dùng chọn hợp đồng, sau đó nhập chỉ số điện nước mới. Chỉ số cũ được lấy từ hóa đơn gần nhất của phòng, kể cả của khách thuê trước, vì đồng hồ điện nước đi theo phòng. Phòng chưa có hóa đơn nào thì người dùng nhập chỉ số ban đầu.

Công thức tính:

> Tổng tiền = tiền phòng + (số điện mới - số điện cũ) × đơn giá điện + (số nước mới - số nước cũ) × đơn giá nước + dịch vụ khác

Hệ thống báo lỗi khi:

- chỉ số mới nhỏ hơn chỉ số cũ;
- hợp đồng đã có hóa đơn trong tháng đó;
- tháng chưa đến, trước tháng bắt đầu hợp đồng, hoặc trước tháng của hóa đơn gần nhất.

![Báo lỗi khi chỉ số mới nhỏ hơn chỉ số cũ](anh/lap-hoa-don-bao-loi.png)

### Danh sách và chi tiết hóa đơn

Danh sách lọc được theo tháng. Trang chi tiết hiện từng khoản tiền.

![Danh sách hóa đơn](anh/danh-sach-hoa-don.png)

![Chi tiết hóa đơn](anh/chi-tiet-hoa-don.png)

Với hóa đơn trong ảnh: 2.500.000 + 85 × 3.500 + 6 × 15.000 + 50.000 = 2.937.500 đồng.

### Thu tiền và in

Nút "Đã thu tiền" đổi trạng thái hóa đơn và lưu thời điểm thu. Nút "In hóa đơn" mở hộp thoại in của trình duyệt. CSS trong khối `@media print` ẩn menu, thanh trên và thông báo; các nút bấm được ẩn bằng lớp `d-print-none` của Bootstrap.

## 4. Luồng MVC

| Thành phần | File |
|---|---|
| Model | `app/Models/HopDong.php`, `app/Models/HoaDon.php` |
| View | `resources/views/hop-dong/`, `resources/views/hoa-don/` |
| Controller | `HopDongController.php`, `HoaDonController.php` trong `app/Http/Controllers/` |
| Route | `routes/web.php` |

Ví dụ khi người dùng bấm "Lập hóa đơn":

1. Trình duyệt gửi `POST /hoa-don`. **Route** kiểm tra đã đăng nhập (middleware `auth`) rồi gọi `HoaDonController::luu()`.
2. **Controller** tìm hợp đồng, lấy chỉ số cũ từ hóa đơn gần nhất của phòng và kiểm tra dữ liệu nhập.
3. Nếu dữ liệu sai, Laravel quay lại form. **View** `hoa-don/form.blade.php` hiện lỗi và giữ dữ liệu đã nhập bằng `old()`.
4. Nếu dữ liệu đúng, Controller tạo **Model** `HoaDon`, gọi `tinhTongTien()` rồi lưu vào bảng `hoa_dons`.
5. Controller chuyển hướng đến trang chi tiết. **View** `hoa-don/chi-tiet.blade.php` hiện hóa đơn vừa lập.

## 5. Các đường dẫn

| Phương thức | Đường dẫn | Chức năng |
|---|---|---|
| GET | `/hop-dong` | Danh sách hợp đồng |
| GET | `/hop-dong/them` | Form lập hợp đồng |
| POST | `/hop-dong` | Lưu hợp đồng |
| POST | `/hop-dong/{hopDong}/ket-thuc` | Kết thúc hợp đồng |
| GET | `/hoa-don` | Danh sách hóa đơn, lọc bằng `?thang=2026-12` |
| GET | `/hoa-don/them` | Form lập hóa đơn |
| POST | `/hoa-don` | Lưu hóa đơn |
| GET | `/hoa-don/{hoaDon}` | Chi tiết hóa đơn |
| POST | `/hoa-don/{hoaDon}/da-thu` | Ghi nhận đã thu tiền |
