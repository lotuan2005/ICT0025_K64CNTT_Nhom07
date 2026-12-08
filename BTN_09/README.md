# BTN_09 – THẢO LUẬN VỀ AJAX

## 1. Giới thiệu

Trong quá trình phát triển ứng dụng web, việc cập nhật dữ liệu mà không phải tải lại toàn bộ trang giúp nâng cao tốc độ và trải nghiệm người dùng. AJAX là một kỹ thuật thường được sử dụng để thực hiện điều này.

Buổi thảo luận BTN_09 tập trung tìm hiểu khái niệm, nguyên lý hoạt động, ưu điểm, hạn chế và cách ứng dụng AJAX trong lập trình web với PHP.

## 2. AJAX là gì?

AJAX là viết tắt của **Asynchronous JavaScript and XML** (JavaScript và XML bất đồng bộ).

AJAX là kỹ thuật cho phép trình duyệt trao đổi dữ liệu với máy chủ ở chế độ bất đồng bộ, sau đó cập nhật một phần nội dung trang web mà không cần tải lại toàn bộ trang.

Mặc dù tên gọi có XML, hiện nay AJAX thường sử dụng JSON để trao đổi dữ liệu giữa trình duyệt và máy chủ.

**Các công nghệ thường sử dụng trong AJAX:**

- HTML/CSS: Xây dựng và trình bày giao diện.
- JavaScript: Xử lý sự kiện và gửi yêu cầu bất đồng bộ.
- XMLHttpRequest hoặc Fetch API: Gửi và nhận dữ liệu từ máy chủ.
- PHP: Xử lý yêu cầu và truy xuất cơ sở dữ liệu.
- JSON: Định dạng dữ liệu trao đổi giữa máy khách và máy chủ.

## 3. Nguyên lý hoạt động của AJAX

AJAX hoạt động theo quy trình cơ bản sau:

1. Người dùng thực hiện một thao tác trên trang web, chẳng hạn nhập từ khóa tìm kiếm.
2. JavaScript tiếp nhận sự kiện.
3. Trình duyệt gửi yêu cầu bất đồng bộ đến máy chủ thông qua Fetch API hoặc XMLHttpRequest.
4. Máy chủ PHP tiếp nhận và xử lý yêu cầu.
5. PHP có thể truy vấn cơ sở dữ liệu MySQL để lấy dữ liệu.
6. Máy chủ trả kết quả về trình duyệt, thường ở định dạng JSON.
7. JavaScript nhận dữ liệu và cập nhật phần giao diện cần thiết.

### Sơ đồ hoạt động

```text
+--------------------------+
|       Người dùng         |
+--------------------------+
            |
            | Thao tác trên giao diện
            v
+--------------------------+
|       Trình duyệt        |
|   HTML / CSS / JavaScript|
+--------------------------+
            |
            | Gửi yêu cầu AJAX
            v
+--------------------------+
|       Máy chủ PHP        |
+--------------------------+
            |
            | Truy vấn dữ liệu
            v
+--------------------------+
|      Cơ sở dữ liệu       |
|          MySQL           |
+--------------------------+
            |
            | Trả kết quả
            v
+--------------------------+
|       Máy chủ PHP        |
+--------------------------+
            |
            | Trả dữ liệu JSON
            v
+--------------------------+
|       JavaScript         |
| Cập nhật một phần giao diện|
+--------------------------+
```

**Lưu ý:** AJAX không thay thế PHP hay MySQL mà kết hợp với các công nghệ này để tạo ra ứng dụng web có khả năng tương tác linh hoạt hơn.

## 4. Ưu điểm và hạn chế của AJAX

### 4.1. Ưu điểm

- Không cần tải lại toàn bộ trang web khi cập nhật dữ liệu.
- Giảm lượng dữ liệu phải truyền tải trong nhiều thao tác.
- Tăng tốc độ phản hồi và cải thiện trải nghiệm người dùng.
- Giúp giao diện web hoạt động linh hoạt, thân thiện hơn.
- Có thể trao đổi dữ liệu với máy chủ theo nhiều định dạng như JSON.

### 4.2. Hạn chế

- Cần có kiến thức về JavaScript và xử lý bất đồng bộ.
- Việc xử lý lỗi và kiểm soát dữ liệu cần được thực hiện cẩn thận.
- Nếu sử dụng AJAX không hợp lý có thể làm tăng số lượng yêu cầu đến máy chủ.
- Cần chú ý bảo mật khi gửi và nhận dữ liệu.
- Không phải trình duyệt hoặc môi trường mạng nào cũng đảm bảo yêu cầu AJAX luôn thành công.

## 5. Ứng dụng AJAX trong PHP

Trong lập trình PHP, AJAX thường được sử dụng để gửi dữ liệu từ trình duyệt đến một file PHP mà không cần tải lại trang.

Có thể sử dụng Fetch API để thực hiện yêu cầu AJAX.

### 5.1. Ví dụ minh họa

Ví dụ: Xây dựng chức năng kiểm tra tên đăng nhập bằng AJAX.

**Bước 1: Tạo file `index.html`**

```html
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Ví dụ AJAX với PHP</title>
</head>
<body>

    <h2>Kiểm tra tên đăng nhập</h2>

    <input type="text" id="tenDangNhap"
           placeholder="Nhập tên đăng nhập">

    <button onclick="kiemTra()">Kiểm tra</button>

    <p id="ketQua"></p>

    <script>
        function kiemTra() {
            const tenDangNhap =
                document.getElementById('tenDangNhap').value;

            fetch('kiem_tra.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    tenDangNhap: tenDangNhap
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('ketQua').textContent =
                    data.thongBao;
            })
            .catch(error => {
                document.getElementById('ketQua').textContent =
                    'Có lỗi xảy ra khi gửi yêu cầu!';
            });
        }
    </script>

</body>
</html>
```

**Bước 2: Tạo file `kiem_tra.php`**

```php
<?php

header('Content-Type: application/json; charset=utf-8');

$duLieu = json_decode(file_get_contents('php://input'), true);

$tenDangNhap = trim($duLieu['tenDangNhap'] ?? '');

if ($tenDangNhap === '') {
    echo json_encode([
        'thongBao' => 'Vui lòng nhập tên đăng nhập!'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Dữ liệu giả lập để minh họa
if ($tenDangNhap === 'admin') {
    echo json_encode([
        'thongBao' => 'Tên đăng nhập đã tồn tại!'
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'thongBao' => 'Tên đăng nhập có thể sử dụng!'
    ], JSON_UNESCAPED_UNICODE);
}

?>
```

**Bước 3: Chạy chương trình**

- Đặt hai file trong cùng một thư mục thuộc `htdocs`.
- Khởi động Apache trong XAMPP.
- Mở trình duyệt và truy cập file `index.html` thông qua localhost.
- Nhập `admin` để kiểm tra kết quả.
- Thử nhập một tên khác để xem thông báo.

**Kết quả:** Trình duyệt gửi dữ liệu đến PHP bằng Fetch API. PHP xử lý và trả về JSON, sau đó JavaScript hiển thị kết quả mà không cần tải lại trang.

*Lưu ý: Đây là ví dụ minh họa nguyên lý AJAX, chưa kết nối cơ sở dữ liệu MySQL.*

## 6. Liên hệ với dự án Quản lý kho hàng mini

Trong dự án Quản lý kho hàng mini được xây dựng bằng PHP và MySQL, AJAX có thể được áp dụng vào nhiều chức năng để cải thiện trải nghiệm người dùng.

Một số chức năng có thể ứng dụng:

| Chức năng | Cách ứng dụng AJAX |
|---|---|
| Tìm kiếm hàng hóa | Hiển thị kết quả tìm kiếm mà không tải lại trang |
| Kiểm tra hàng hóa | Kiểm tra thông tin hàng hóa khi người dùng nhập dữ liệu |
| Chọn nhà cung cấp | Tải thông tin liên quan sau khi chọn nhà cung cấp |
| Thống kê kho | Cập nhật một số dữ liệu thống kê mà không tải lại toàn bộ trang |

Việc áp dụng AJAX giúp các thao tác trong hệ thống quản lý kho trở nên nhanh chóng và thuận tiện hơn.

## 7. Kết luận

Qua buổi thảo luận, nhóm đã tìm hiểu được khái niệm AJAX, nguyên lý hoạt động, các công nghệ liên quan, ưu điểm và hạn chế của AJAX.

Bên cạnh đó, nhóm đã tìm hiểu cách kết hợp AJAX với PHP thông qua Fetch API và JSON để trao đổi dữ liệu giữa trình duyệt và máy chủ.

AJAX là một kỹ thuật hữu ích trong phát triển ứng dụng web hiện đại. Việc vận dụng AJAX hợp lý vào dự án Quản lý kho hàng mini có thể giúp cải thiện tốc độ phản hồi và nâng cao trải nghiệm người dùng.

## 8. Tài liệu tham khảo

1. MDN Web Docs – [AJAX](https://developer.mozilla.org/en-US/docs/Glossary/AJAX).
2. MDN Web Docs – [Using the Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch).
3. PHP Documentation – [PHP Manual](https://www.php.net/manual/en/).
4. W3Schools – [AJAX Tutorial](https://www.w3schools.com/js/js_ajax_intro.asp).

---

**Sản phẩm thảo luận BTN_09 – Chủ đề: AJAX**

**Nhóm:** Nhóm 07

**Môn học:** Lập trình ứng dụng web