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