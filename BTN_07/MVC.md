# TÌM HIỂU MÔ HÌNH MVC VÀ ỨNG DỤNG TRONG QUẢN LÝ KHO HÀNG MINI

## 1. Khái niệm mô hình MVC

MVC (Model – View – Controller) là mô hình kiến trúc phần mềm giúp tổ chức mã nguồn ứng dụng thành ba thành phần riêng biệt:

- **Model:** Quản lý dữ liệu và xử lý các nghiệp vụ của ứng dụng.
- **View:** Hiển thị giao diện và dữ liệu cho người dùng.
- **Controller:** Tiếp nhận yêu cầu, điều phối hoạt động giữa Model và View.

Mục đích của MVC là tách biệt phần dữ liệu, giao diện và xử lý điều khiển, giúp mã nguồn dễ quản lý và bảo trì hơn.

## 2. Vai trò của các thành phần trong MVC

### 2.1. Model

Model chịu trách nhiệm quản lý dữ liệu và xử lý các quy tắc nghiệp vụ.

Trong hệ thống Quản lý kho hàng mini, Model có thể đảm nhiệm:

- Truy vấn danh sách hàng hóa từ MySQL.
- Thêm, sửa và xóa thông tin hàng hóa.
- Kiểm tra và cập nhật số lượng tồn kho.
- Xử lý dữ liệu phiếu nhập và phiếu xuất.

Model không trực tiếp hiển thị giao diện cho người dùng.

### 2.2. View

View chịu trách nhiệm hiển thị dữ liệu và giao diện cho người dùng.

Trong hệ thống Quản lý kho hàng mini, View có thể bao gồm:

- Giao diện danh sách hàng hóa.
- Biểu mẫu thêm và sửa hàng hóa.
- Giao diện quản lý phiếu nhập.
- Giao diện quản lý phiếu xuất.
- Trang hiển thị thông tin tồn kho.

View nhận dữ liệu từ Controller để hiển thị, không trực tiếp truy cập cơ sở dữ liệu.

### 2.3. Controller

Controller đóng vai trò trung gian, tiếp nhận yêu cầu từ người dùng và điều phối hoạt động giữa Model và View.

Trong hệ thống Quản lý kho hàng mini, Controller có thể thực hiện:

- Tiếp nhận yêu cầu thêm hàng hóa.
- Kiểm tra dữ liệu người dùng nhập.
- Gọi Model để lưu hoặc cập nhật dữ liệu.
- Lấy dữ liệu từ Model và chuyển đến View.
- Xử lý lỗi và lựa chọn giao diện phù hợp để phản hồi.

## 3. Luồng hoạt động của MVC

Quy trình hoạt động cơ bản của MVC:

1. Người dùng gửi yêu cầu thông qua trình duyệt.
2. Router xác định Controller và phương thức xử lý tương ứng.
3. Controller tiếp nhận yêu cầu, kiểm tra dữ liệu và gọi Model.
4. Model thực hiện xử lý nghiệp vụ hoặc truy vấn cơ sở dữ liệu.
5. Model trả kết quả về Controller.
6. Controller chuyển dữ liệu cho View.
7. View tạo giao diện và trả kết quả về trình duyệt.

## 4. Áp dụng MVC vào hệ thống Quản lý kho hàng mini

Có thể tổ chức mã nguồn PHP theo mô hình MVC như sau:

```text
QuanLyKho/
│
├── config/
│   └── database.php
│
├── models/
│   ├── HangHoa.php
│   ├── LoaiHang.php
│   ├── PhieuNhap.php
│   └── PhieuXuat.php
│
├── controllers/
│   ├── HangHoaController.php
│   ├── PhieuNhapController.php
│   └── PhieuXuatController.php
│
├── views/
│   ├── hanghoa/
│   ├── phieunhap/
│   └── phieuxuat/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
└── index.php
```

Trong đó:

- Thư mục `models` chứa các tệp xử lý dữ liệu và nghiệp vụ.
- Thư mục `views` chứa các giao diện hiển thị.
- Thư mục `controllers` chứa các tệp tiếp nhận và xử lý yêu cầu.
- Thư mục `config` chứa cấu hình kết nối cơ sở dữ liệu.
- Tệp `index.php` đóng vai trò điểm truy cập và điều hướng yêu cầu.

Đây là cấu trúc đề xuất để tổ chức lại mã nguồn dự án theo MVC.

## 5. Ưu điểm và nhược điểm của MVC

### Ưu điểm

- Tách biệt dữ liệu, giao diện và xử lý điều khiển.
- Mã nguồn rõ ràng, dễ quản lý và bảo trì.
- Thuận tiện cho việc kiểm thử và mở rộng chức năng.
- Nhiều thành viên có thể phối hợp phát triển các thành phần khác nhau.

### Nhược điểm

- Có thể làm tăng số lượng tệp và mã nguồn.
- Người mới học cần thời gian để hiểu cách tổ chức.
- Với ứng dụng nhỏ, việc áp dụng MVC có thể làm tăng độ phức tạp.
- Cần tuân thủ đúng vai trò của từng thành phần để tránh trộn lẫn mã nguồn.

## 6. Một số framework PHP hỗ trợ MVC

Một số framework PHP phổ biến có hỗ trợ mô hình MVC:

- **Laravel:** Cung cấp Eloquent ORM, Controller, Blade và hệ thống định tuyến.
- **Symfony:** Hỗ trợ tổ chức ứng dụng với các thành phần như Doctrine và Twig.
- **CodeIgniter:** Framework PHP có cấu trúc tương đối gọn nhẹ.
- **CakePHP:** Hỗ trợ phát triển ứng dụng theo mô hình MVC.
- **Yii:** Framework PHP hỗ trợ xây dựng ứng dụng web.

## 7. Kết luận

MVC là mô hình tổ chức mã nguồn giúp phân chia rõ ràng giữa dữ liệu, giao diện và xử lý điều khiển. Việc áp dụng MVC vào hệ thống Quản lý kho hàng mini giúp mã nguồn PHP có cấu trúc rõ ràng, thuận tiện cho việc phát triển, kiểm thử và bảo trì trong tương lai.