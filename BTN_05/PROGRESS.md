# PROGRESS – BÀI TẬP NHÓM BTN05

## 1. Thông tin chung

- **Tên đề tài:** Quản lý kho hàng mini
- **Nhóm:** 07
- **Ngôn ngữ lập trình:** PHP
- **Cơ sở dữ liệu:** MySQL
- **Công cụ:** Visual Studio Code, XAMPP, phpMyAdmin

## 2. Phân công và đóng góp của thành viên

- **Lò Minh Tuân (Nhóm trưởng):** Phụ trách `ket_noi.php`, thiết lập kết nối PHP với MySQL bằng PDO; tích hợp các phần code của thành viên, kiểm tra và sửa lỗi, thống nhất cách triển khai, tổng hợp báo cáo.
- **Pi Pu Xông Xay Ko:** Phụ trách `them_hanghoa.php`, xây dựng biểu mẫu nhập thông tin hàng hóa và xử lý việc thêm dữ liệu vào cơ sở dữ liệu.
- **Lò Văn Hảo:** Phụ trách `danh_sach.php`, xây dựng chức năng truy vấn và hiển thị danh sách hàng hóa.
- **Vong Xay Si Vi Xay:** Phụ trách `index.php`, xây dựng giao diện trang chủ và liên kết đến các chức năng của hệ thống.

Các thành viên phối hợp kiểm tra chéo, trao đổi và hỗ trợ sửa lỗi trong quá trình tích hợp.

## 3. Cách nhóm triển khai và hoàn thiện bài tập

**Bước 1: Chuẩn bị cơ sở dữ liệu**

- Thống nhất sử dụng cơ sở dữ liệu `quanlykhohangmini`.
- Xây dựng và kiểm tra cấu trúc các bảng bằng MySQL.
- Chuẩn bị file `quanlykhohangmini.sql` để khởi tạo dữ liệu.

**Bước 2: Phân công xây dựng chức năng**

- Mỗi thành viên phụ trách một file PHP theo nhiệm vụ được giao.
- Nhóm thống nhất sử dụng PDO để kết nối và thao tác với cơ sở dữ liệu.
- Sử dụng chung file `style.css` để định dạng giao diện.

**Bước 3: Tích hợp chương trình**

- Kết nối các file PHP với cơ sở dữ liệu thông qua `ket_noi.php`.
- Liên kết trang chủ với chức năng thêm hàng hóa và xem danh sách.
- Kiểm tra sự thống nhất giữa tên biến, phương thức kết nối và cấu trúc bảng dữ liệu.
- Điều chỉnh code để các chức năng có thể hoạt động cùng nhau.

**Bước 4: Kiểm tra và hoàn thiện**

- Chạy chương trình trên XAMPP.
- Kiểm tra kết nối cơ sở dữ liệu.
- Kiểm tra việc thêm hàng hóa và lưu số lượng.
- Kiểm tra việc truy vấn, hiển thị danh sách hàng hóa.
- Sửa lỗi phát sinh trong quá trình tích hợp và điều chỉnh giao diện.

## 4. Các yêu cầu đã thực hiện

- Xây dựng giao diện quản lý kho hàng mini bằng PHP và CSS.
- Kết nối PHP với MySQL bằng PDO.
- Sử dụng biểu mẫu `POST` để nhận dữ liệu người dùng nhập.
- Sử dụng `PREPARE` và tham số khi thực hiện câu lệnh `INSERT`.
- Sử dụng `SELECT` để lấy danh sách hàng hóa từ cơ sở dữ liệu.
- Sử dụng vòng lặp `foreach` để duyệt và hiển thị danh sách.
- Sử dụng `htmlspecialchars()` để xử lý văn bản trước khi hiển thị trong HTML.
- Sử dụng điều kiện để kiểm tra dữ liệu nhập và thông báo kết quả.
- Tách CSS thành file `style.css` dùng chung cho giao diện.

## 5. Hạn chế của bài tập

- Hệ thống mới tập trung vào chức năng thêm và xem danh sách hàng hóa.
- Chưa có chức năng sửa, xóa và tìm kiếm hàng hóa.
- Chưa hoàn thiện các nghiệp vụ nhập kho, xuất kho và thống kê số lượng tồn.
- Chưa có chức năng đăng nhập và phân quyền người dùng.
- Giao diện mới ở mức cơ bản, chưa tối ưu đầy đủ cho mọi kích thước màn hình.

## 6. Kết luận

Qua bài tập, các thành viên đã thực hành cách xây dựng ứng dụng web bằng PHP kết hợp MySQL; sử dụng biểu mẫu POST, câu lệnh SQL có tham số, truy vấn dữ liệu và hiển thị kết quả bằng vòng lặp.

Nhóm đã phối hợp phân công, xây dựng từng chức năng, tích hợp và kiểm tra chương trình. Sản phẩm hiện tập trung vào các chức năng cơ bản, là nền tảng để tiếp tục phát triển hệ thống quản lý kho hàng trong các bài tập tiếp theo.