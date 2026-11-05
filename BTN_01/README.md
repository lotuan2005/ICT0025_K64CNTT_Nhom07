# BÀI TẬP PHP – QUẢN LÝ KHO HÀNG MINI

## 1. Thông tin nhóm

- **Tên đề tài:** Xây dựng chương trình quản lý kho hàng mini bằng PHP.
- **Nhóm:** 07
- **Nhóm trưởng:** Lò Minh Tuân
- **Thành viên 2:** Lò Văn Hảo
- **Thành viên 3:** Pi Pu Xông Xay Ko
- **Thành viên 4:** Vong Xay Si Vi Xay

## 2. Giới thiệu

Bài tập nhằm thực hành các kiến thức cơ bản của ngôn ngữ PHP, bao gồm cú pháp, biến, hằng, kiểu dữ liệu, toán tử và vận dụng tổng hợp.

Nhóm lựa chọn chủ đề quản lý kho hàng mini để xây dựng các ví dụ minh họa. Chương trình tập trung vào thực hành PHP cơ bản, chưa sử dụng cơ sở dữ liệu và chưa xây dựng các chức năng quản lý kho hoàn chỉnh.

## 3. Nội dung thực hiện

### 3.1. File `01_cu_phap.php` – Cú pháp PHP (2.1–2.2)

**Nội dung thực hiện:**

- Tạo trang HTML có chứa đoạn mã PHP `<?php ... ?>`.
- Sử dụng lệnh `echo` để hiển thị tên bài và lời chào.
- Viết chú thích trong mã PHP.
- Thử sửa nội dung thông báo và chạy lại chương trình để quan sát kết quả.

**Trả lời câu hỏi:**

- PHP được thực thi ở phía máy chủ (Server), thông qua máy chủ web có hỗ trợ PHP.
- Trình duyệt nhận được kết quả đầu ra do máy chủ gửi về, thường là mã HTML. Trình duyệt không nhận được mã nguồn PHP ban đầu.

### 3.2. File `02_bien.php` – Biến trong PHP (2.3)

**Nội dung thực hiện:**

- Khai báo các biến lưu tên mặt hàng, số lượng và đơn giá.
- In giá trị của các biến ra màn hình.
- Thay đổi số lượng mặt hàng và in lại giá trị sau khi thay đổi.
- Sử dụng toán tử `.` để nối các chuỗi ký tự.

**Trả lời câu hỏi:**

**Quy tắc đặt tên biến trong PHP:**

- Tên biến phải bắt đầu bằng dấu `$`.
- Ký tự đầu tiên sau dấu `$` phải là chữ cái hoặc dấu gạch dưới `_`.
- Tên biến có thể chứa chữ cái, chữ số và dấu gạch dưới.
- Tên biến không được bắt đầu bằng chữ số.

**Ví dụ:**

- Tên biến hợp lệ: `$tenHang`, `$soLuong`, `$donGia`.
- Tên biến không hợp lệ: `$123hang` vì bắt đầu bằng chữ số.

**So sánh với ngôn ngữ C/Java:**

- Giống nhau: Cả PHP, C và Java đều sử dụng biến để lưu trữ dữ liệu và phục vụ quá trình xử lý chương trình.
- Khác nhau: PHP sử dụng dấu `$` trước tên biến và không bắt buộc khai báo kiểu dữ liệu khi tạo biến. Trong khi đó, C và Java thường yêu cầu khai báo kiểu dữ liệu trước khi sử dụng biến.

### 3.3. File `03_hang.php` – Hằng trong PHP (2.4)

**Nội dung thực hiện:**

- Khai báo ít nhất một hằng bằng từ khóa `const`.
- Sử dụng hằng để lưu đơn vị tiền tệ.
- Kết hợp hằng với các biến để hiển thị thông tin mặt hàng và kết quả tính toán.

**Phân biệt biến và hằng:**

- Biến dùng để lưu trữ dữ liệu có thể thay đổi trong quá trình thực hiện chương trình. Tên biến bắt đầu bằng dấu `$`.
- Hằng dùng để lưu trữ một giá trị cố định, không thể thay đổi sau khi khai báo. Khi sử dụng hằng không cần dấu `$`.

### 3.4. File `04_kieu_du_lieu.php` – Kiểu dữ liệu trong PHP (2.5)

**Nội dung thực hiện:**

Sử dụng hàm `var_dump()` để kiểm tra các kiểu dữ liệu khác nhau trong PHP, bao gồm:

- `$tenHang`: kiểu `string`, giá trị `"Ban phim"`.
- `$soLuong`: kiểu `integer`, giá trị `10`.
- `$donGia`: kiểu `float`, giá trị `150000.5`.
- `$conHang`: kiểu `boolean`, giá trị `true`.
- `$ghiChu`: kiểu `NULL`, giá trị `null`.

**Thử ép kiểu dữ liệu:**

- `$chuoiSo`: kiểu `string`, giá trị ban đầu là `"12"`.
- `$soNguyen`: kiểu `integer`, giá trị sau khi ép kiểu là `12`.

Sử dụng `(int)` để chuyển chuỗi số `"12"` sang kiểu số nguyên.

**Nhận xét:**

PHP hỗ trợ nhiều kiểu dữ liệu khác nhau. Hàm `var_dump()` giúp kiểm tra kiểu dữ liệu và giá trị của biến. Ngoài ra, PHP cho phép ép kiểu dữ liệu khi cần thiết để phục vụ các phép tính và xử lý dữ liệu.

### 3.5. File `05_toan_tu.php` – Toán tử trong PHP (2.6)

**Nội dung thực hiện:**

Sử dụng hai số khác 0:

- Số thứ nhất: `$a = 20`.
- Số thứ hai: `$b = 5`.

Kết quả các phép toán:

- Phép cộng: `20 + 5 = 25`.
- Phép trừ: `20 - 5 = 15`.
- Phép nhân: `20 * 5 = 100`.
- Phép chia: `20 / 5 = 4`.
- Phép chia lấy dư: `20 % 5 = 0`.

**Phép gán kết hợp:**

Ban đầu `$soLuong = 10`. Sau khi thực hiện `$soLuong += 5`, giá trị mới của biến là `15`.

**Kết quả so sánh:**

- `5 == "5"` cho kết quả `true`.
- `5 === "5"` cho kết quả `false`.

**Giải thích sự khác nhau giữa `==` và `===`:**

- `==` so sánh giá trị, PHP có thể tự chuyển đổi kiểu dữ liệu khi so sánh.
- `===` so sánh cả giá trị và kiểu dữ liệu, không tự chuyển đổi kiểu.

**Biểu thức logic:**

Sử dụng biểu thức `$kiemTraSoLuong > 0 && $kiemTraGia > 0`.

Kết quả là `true` khi cả số lượng và đơn giá đều lớn hơn 0.

### 3.6. File `06_van_dung.php` – Vận dụng tổng hợp

**Nội dung thực hiện:**

Xây dựng ví dụ tính toán chi phí nhập một mặt hàng vào kho mini.

Chương trình sử dụng:

- Biến `$tenHang` để lưu tên mặt hàng.
- Biến `$soLuong` để lưu số lượng.
- Biến `$donGia` để lưu đơn giá.
- Hằng `TY_LE_PHI` để lưu tỷ lệ phí 5%.

**Công thức tính toán:**

- Tiền hàng = `(Số lượng * Đơn giá)`.
- Tiền phí = `(Tiền hàng * Tỷ lệ phí)`.
- Tổng tiền = `(Tiền hàng + Tiền phí)`.

**Bộ dữ liệu thử nghiệm thứ nhất:**

- Tên hàng: Bàn phím.
- Số lượng: 3.
- Đơn giá: 25.000 VNĐ.
- Tỷ lệ phí: 5%.
- Tiền hàng: 3 * 25.000 = 75.000 VNĐ.
- Tiền phí: 75.000 * 5% = 3.750 VNĐ.
- Tổng tiền: 75.000 + 3.750 = **78.750 VNĐ**.

**Bộ dữ liệu thử nghiệm thứ hai:**

- Tên hàng: Chuột máy tính.
- Số lượng: 4.
- Đơn giá: 50.000 VNĐ.
- Tỷ lệ phí: 5%.
- Tiền hàng: 4 * 50.000 = 200.000 VNĐ.
- Tiền phí: 200.000 * 5% = 10.000 VNĐ.
- Tổng tiền: 200.000 + 10.000 = **210.000 VNĐ**.

*Lưu ý: Để kiểm tra bộ dữ liệu thứ hai, thay đổi giá trị các biến trong file `06_van_dung.php` rồi chạy lại chương trình.*

## 4. Cấu trúc thư mục

```text
QuanLyKhoMini_Nhom07/
│
├── 01_cu_phap.php
├── 02_bien.php
├── 03_hang.php
├── 04_kieu_du_lieu.php
├── 05_toan_tu.php
├── 06_van_dung.php
│
└── README.md
```

## 5. Hướng dẫn chạy chương trình

1. Cài đặt XAMPP và khởi động Apache.
2. Sao chép thư mục `QuanLyKhoMini_Nhom07` vào thư mục `htdocs` của XAMPP.
3. Mở trình duyệt và truy cập địa chỉ:

```text
http://localhost/QuanLyKhoMini_Nhom07/
```

4. Chọn từng file PHP để xem kết quả thực hiện.

Ví dụ:

```text
http://localhost/QuanLyKhoMini_Nhom07/01_cu_phap.php
```

## 6. Kết luận

Qua bài tập, nhóm đã thực hành được những kiến thức cơ bản của ngôn ngữ PHP như cú pháp, biến, hằng, kiểu dữ liệu, toán tử và vận dụng tổng hợp.

Các ví dụ được xây dựng theo chủ đề quản lý kho hàng mini, giúp các thành viên hiểu rõ hơn cách khai báo, sử dụng biến, xử lý dữ liệu và thực hiện các phép tính trong PHP.