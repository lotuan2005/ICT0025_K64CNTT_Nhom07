# BTN_08 – TÌM HIỂU INCLUDE VÀ REQUIRE TRONG PHP

## 1. Mục tiêu

Tìm hiểu hai câu lệnh `include` và `require` trong PHP, nắm được chức năng, cách sử dụng, sự khác nhau và ứng dụng trong xây dựng website.

## 2. Khái niệm

### 2.1. Include

`include` là câu lệnh PHP dùng để chèn nội dung của một tệp khác vào tệp PHP hiện tại.

Nếu tệp được gọi không tồn tại, PHP phát sinh cảnh báo (Warning), nhưng chương trình vẫn có thể tiếp tục thực thi.

Cú pháp:

```php
include 'ten_file.php';
```

### 2.2. Require

`require` cũng dùng để chèn nội dung của một tệp khác vào tệp PHP hiện tại.

Nếu tệp được gọi không tồn tại, PHP phát sinh lỗi nghiêm trọng (Fatal Error) và dừng thực thi chương trình.

Cú pháp:

```php
require 'ten_file.php';
```

## 3. Phân biệt include và require

| Tiêu chí | include | require |
|---|---|---|
| Chức năng | Chèn tệp | Chèn tệp |
| Khi không tìm thấy tệp | Warning | Fatal Error |
| Tiếp tục thực thi | Có thể tiếp tục | Dừng thực thi |
| Sử dụng | Tệp bổ sung | Tệp bắt buộc |

## 4. Include_once và require_once

Ngoài hai câu lệnh trên, PHP còn cung cấp:

- `include_once`: Chèn tệp nếu tệp đó chưa được chèn trước đó.
- `require_once`: Bắt buộc chèn tệp nếu tệp đó chưa được chèn trước đó.

Hai câu lệnh này giúp tránh việc nạp cùng một tệp nhiều lần.

## 5. Ví dụ thực hành

**File: header.php**

```php
<h2>Quản lý kho hàng mini</h2>
```

**File: index.php**

```php
<?php
include 'header.php';
?>

<p>Đây là trang quản lý hàng hóa.</p>
```

Kết quả: Khi chạy `index.php`, nội dung trong `header.php` được hiển thị cùng với nội dung của trang hiện tại.

Ví dụ sử dụng require:

```php
<?php
require 'ket_noi.php';

$sql = "SELECT * FROM hanghoa";
$stmt = $conn->query($sql);
?>
```

Trong ví dụ này, `ket_noi.php` chứa mã kết nối cơ sở dữ liệu. Nếu không có tệp kết nối thì chương trình không thể thực hiện truy vấn dữ liệu.

## 6. Ứng dụng trong project Quản lí kho hàng mini

Nhóm có thể sử dụng `include` và `require` để:

- Tái sử dụng phần giao diện như header, menu và footer.
- Tách riêng tệp kết nối cơ sở dữ liệu.
- Hạn chế viết lặp lại mã nguồn.
- Giúp mã nguồn dễ quản lý và bảo trì hơn.

Ví dụ:

```php
<?php
require_once 'ket_noi.php';
include 'header.php';
include 'menu.php';
?>
```

Trong đó, `require_once` được sử dụng cho tệp kết nối cơ sở dữ liệu vì đây là thành phần quan trọng; `include` được sử dụng để chèn các thành phần giao diện.

*Lưu ý: Đây là ví dụ áp dụng đề xuất. Nhóm cần kiểm tra và tích hợp vào mã nguồn thực tế trước khi báo cáo đã hoàn thành.*

## 7. Kết luận

Qua quá trình tìm hiểu, nhóm nhận thấy `include` và `require` là hai câu lệnh quan trọng trong PHP, giúp chia nhỏ chương trình, tái sử dụng mã nguồn và tổ chức các tệp hợp lý.

Việc lựa chọn câu lệnh phù hợp phụ thuộc vào mức độ quan trọng của tệp cần chèn.

## 8. Kết quả thảo luận

Nhóm đã tìm hiểu:

- Khái niệm và cú pháp của `include`, `require`.
- Sự khác nhau giữa hai câu lệnh.
- Cách sử dụng `include_once`, `require_once`.
- Ví dụ thực hành và khả năng ứng dụng vào project Quản lí kho hàng mini.

## 9. Thông tin nhóm

- Tên đề tài: Quản lí kho hàng mini.
- Sản phẩm học tập: BTN_08.
- Nội dung: Tìm hiểu INCLUDE và REQUIRE.
- Nhóm thực hiện: Nhóm 07.