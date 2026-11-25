# QUẢN LÝ KHO HÀNG MINI

## 1. Giới thiệu

Dự án xây dựng hệ thống quản lý kho hàng mini nhằm hỗ trợ quản lý hàng hóa, loại hàng, nhà cung cấp, tài khoản, phiếu nhập và phiếu xuất.

Hệ thống giúp theo dõi số lượng hàng hóa trong kho, quản lý hoạt động nhập – xuất và hỗ trợ kiểm soát tồn kho.

## 2. Công nghệ sử dụng

- Ngôn ngữ lập trình: PHP.
- Hệ quản trị cơ sở dữ liệu: MySQL.
- Giao diện: HTML, CSS.
- Công cụ phát triển: Visual Studio Code, XAMPP.
- Công cụ thiết kế sơ đồ: Draw.io, PlantUML.

## 3. Chức năng chính

- Quản lý tài khoản người dùng.
- Quản lý loại hàng.
- Quản lý hàng hóa.
- Quản lý nhà cung cấp.
- Quản lý phiếu nhập và chi tiết phiếu nhập.
- Quản lý phiếu xuất và chi tiết phiếu xuất.
- Theo dõi số lượng hàng hóa tồn kho.

## 4. Cấu trúc cơ sở dữ liệu

Cơ sở dữ liệu sử dụng MySQL, gồm 8 bảng chính:

- `loaihang`: Lưu thông tin loại hàng.
- `nhacungcap`: Lưu thông tin nhà cung cấp.
- `taikhoan`: Lưu thông tin tài khoản.
- `hanghoa`: Lưu thông tin hàng hóa và số lượng tồn.
- `phieunhap`: Lưu thông tin phiếu nhập.
- `chitietphieunhap`: Lưu chi tiết hàng hóa trong phiếu nhập.
- `phieuxuat`: Lưu thông tin phiếu xuất.
- `chitietphieuxuat`: Lưu chi tiết hàng hóa trong phiếu xuất.

## 5. Hướng dẫn cài đặt cơ sở dữ liệu

1. Cài đặt và khởi động XAMPP.
2. Khởi động Apache và MySQL.
3. Truy cập phpMyAdmin.
4. Tạo cơ sở dữ liệu có tên `quanlykho_mini`.
5. Chọn cơ sở dữ liệu vừa tạo và mở chức năng Import.
6. Chọn file `database.sql` trong thư mục dự án.
7. Nhấn Import để hoàn tất.

## 6. Tài liệu thiết kế

Thư mục `ThietKe` chứa các tài liệu thiết kế của hệ thống, bao gồm:

- Tài liệu thiết kế hệ thống (`ThietKe.pdf`).
- Sơ đồ ERD.
- Biểu đồ Use Case.
- Biểu đồ Activity.
- Biểu đồ Sequence.
- Biểu đồ Class.
- Biểu đồ State.
- Biểu đồ Deployment.
- Các tệp nguồn sơ đồ có thể chỉnh sửa.

## 7. Phân công và đóng góp

- `PHAN_CONG.md`: Ghi nhận nhiệm vụ được phân công cho từng thành viên.
- `DONG_GOP.md`: Ghi nhận kết quả thực hiện và đóng góp của từng thành viên.

## 8. Thành viên thực hiện

- Lò Minh Tuân – Nhóm trưởng.
- Lò Văn Hảo.
- Pi Pu Xông Xay Ko.
- Vong Xay Si Vi Xay.
- Vàng Hồng Mạnh.

## 9. Mục đích dự án

Dự án được thực hiện phục vụ bài tập lớn môn học, nhằm vận dụng kiến thức phân tích, thiết kế hệ thống thông tin và xây dựng cơ sở dữ liệu cho một hệ thống quản lý kho hàng mini.