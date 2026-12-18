# QUẢN LÝ KHO HÀNG MINI – NHÓM 07

## 1. Giới thiệu

Quản lý kho hàng mini là ứng dụng web được xây dựng nhằm hỗ trợ quản lý hàng hóa, nhà cung cấp, phiếu nhập, phiếu xuất và theo dõi số lượng hàng tồn kho. Hệ thống sử dụng PHP kết hợp MySQL/MariaDB.

## 2. Công nghệ sử dụng

- PHP
- MySQL/MariaDB
- HTML, CSS, JavaScript
- AJAX
- PDO
- CSV UTF-8
- XAMPP
- Git và GitHub

## 3. Chức năng chính

- Đăng nhập, đăng xuất và phân quyền người dùng.
- Quản lý tài khoản.
- Quản lý loại hàng và hàng hóa.
- Tìm kiếm hàng hóa.
- Quản lý nhà cung cấp.
- Lập và xem phiếu nhập kho.
- Lập và xem phiếu xuất kho.
- Thống kê hàng hóa và cảnh báo hàng tồn thấp.
- Nhập dữ liệu hàng hóa từ tệp CSV.
- Xuất dữ liệu hàng hóa ra tệp CSV.
- Tương tác AJAX.

## 4. Phân quyền người dùng

| Chức năng | Admin | Nhân viên |
|---|---|---|
| Đăng nhập, đăng xuất | Có | Có |
| Xem, tìm kiếm hàng hóa | Có | Có |
| Thêm, sửa, xóa hàng hóa | Có | Không |
| Quản lý nhà cung cấp | Có | Không |
| Quản lý tài khoản | Có | Không |
| Nhập CSV | Có | Không |
| Xuất CSV | Có | Có |
| Xem thống kê | Có | Không |
| Nhập kho, xuất kho | Có | Có |

## 5. Cơ sở dữ liệu

Tên cơ sở dữ liệu: `quanlykho_mini`.

Cơ sở dữ liệu gồm 8 bảng:

1. `taikhoan`
2. `loaihang`
3. `hanghoa`
4. `nhacungcap`
5. `phieunhap`
6. `chitietphieunhap`
7. `phieuxuat`
8. `chitietphieuxuat`

Cơ sở dữ liệu sử dụng InnoDB và bộ mã utf8mb4. Mã hàng hóa sử dụng kiểu VARCHAR(20), trường hinhAnh lưu đường dẫn hình ảnh sản phẩm.

## 6. Hướng dẫn cài đặt

### Bước 1: Chuẩn bị môi trường

- Cài đặt XAMPP.
- Khởi động Apache và MySQL.

### Bước 2: Sao chép mã nguồn

Đưa thư mục dự án vào:

`C:\xampp\htdocs\BAI_TAP_LON`

### Bước 3: Tạo cơ sở dữ liệu

- Truy cập `http://localhost/phpmyadmin`.
- Tạo cơ sở dữ liệu tên `quanlykho_mini`.
- Chọn cơ sở dữ liệu vừa tạo.
- Import tệp SQL của dự án.

### Bước 4: Cấu hình kết nối

Mở tệp cấu hình kết nối cơ sở dữ liệu trong thư mục `config` và điều chỉnh thông tin máy chủ, tên cơ sở dữ liệu, tài khoản MySQL phù hợp với máy tính.

Không công khai mật khẩu hoặc thông tin kết nối hosting trong repository.

### Bước 5: Truy cập website

Mở trình duyệt và truy cập:

`http://localhost/BAI_TAP_LON`

## 7. Nhập và xuất CSV

Hệ thống hỗ trợ nhập và xuất dữ liệu hàng hóa bằng CSV UTF-8.

Các trường dữ liệu nhập gồm:

`maHang, tenHang, maLoai, donViTinh, donGia, soLuong, mucTonToiThieu`

Chức năng nhập CSV có kiểm tra dữ liệu không hợp lệ và mã hàng trùng lặp. Quyền nhập CSV chỉ dành cho Admin; quyền xuất CSV dành cho Admin và Nhân viên.

## 8. Bảo mật

Hệ thống áp dụng các biện pháp:

- Sử dụng PDO Prepared Statements.
- Kiểm tra dữ liệu đầu vào.
- Escape dữ liệu khi hiển thị.
- Sử dụng CSRF Token.
- Kiểm tra quyền truy cập phía máy chủ.
- Băm và xác minh mật khẩu.
- Cấu hình Session an toàn.

## 9. Kiểm thử

Hệ thống được kiểm thử với các trường hợp:

- Dữ liệu hợp lệ, không hợp lệ và dữ liệu rỗng.
- Mã hàng trùng lặp.
- Tài khoản có quyền và không có quyền.
- Nhập và xuất CSV.
- Nghiệp vụ nhập kho và xuất kho.
- Cập nhật số lượng tồn kho.
- Truy cập chức năng khi chưa đăng nhập hoặc không đủ quyền.

Chi tiết kết quả kiểm thử được trình bày trong báo cáo của nhóm.

## 10. Thành viên nhóm

Danh sách nhiệm vụ được trình bày trong tệp `PHAN_CONG.md`. Nội dung đóng góp và minh chứng của từng thành viên được ghi trong `DONG_GOP.md`.

## 11. Website demo

https://quanlykhohangmini.infinityfree.me/

Tài khoản dùng để kiểm tra sản phẩm được cung cấp riêng cho giảng viên theo hướng dẫn. Không công khai mật khẩu trong repository.