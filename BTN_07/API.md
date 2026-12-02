# TÌM HIỂU API VÀ ỨNG DỤNG TRONG QUẢN LÝ KHO HÀNG MINI

## 1. Khái niệm API

API (Application Programming Interface) là giao diện lập trình ứng dụng, cho phép các phần mềm hoặc hệ thống khác nhau giao tiếp và trao đổi dữ liệu với nhau thông qua các quy tắc được xác định.

Trong lập trình web, API thường được sử dụng để gửi yêu cầu đến máy chủ và nhận dữ liệu trả về, phổ biến nhất là định dạng JSON.

## 2. RESTful API

RESTful API là cách xây dựng API dựa trên các nguyên tắc REST. API thường sử dụng URL để xác định tài nguyên và các phương thức HTTP để thực hiện thao tác trên tài nguyên đó.

Các phương thức HTTP phổ biến:

- **GET:** Lấy dữ liệu.
- **POST:** Thêm dữ liệu mới.
- **PUT:** Cập nhật toàn bộ thông tin của tài nguyên.
- **PATCH:** Cập nhật một phần thông tin.
- **DELETE:** Xóa dữ liệu.

## 3. Các mã trạng thái HTTP thường gặp

- **200 OK:** Yêu cầu được xử lý thành công.
- **201 Created:** Tạo dữ liệu thành công.
- **204 No Content:** Yêu cầu thành công nhưng không có nội dung trả về.
- **400 Bad Request:** Yêu cầu không hợp lệ.
- **401 Unauthorized:** Chưa xác thực.
- **403 Forbidden:** Không có quyền truy cập.
- **404 Not Found:** Không tìm thấy tài nguyên.
- **422 Unprocessable Entity:** Dữ liệu gửi lên không hợp lệ.
- **500 Internal Server Error:** Lỗi phía máy chủ.

## 4. Dữ liệu JSON trong PHP

JSON (JavaScript Object Notation) là định dạng dữ liệu thường được sử dụng để trao đổi thông tin giữa API và các ứng dụng.

PHP cung cấp hai hàm thường dùng:

- `json_encode()`: Chuyển dữ liệu PHP thành chuỗi JSON.
- `json_decode()`: Chuyển chuỗi JSON thành dữ liệu PHP.

Ví dụ:

```php
<?php
$hangHoa = [
    "maHang" => "SP001",
    "tenHang" => "Bàn phím",
    "soLuong" => 10
];

header('Content-Type: application/json; charset=utf-8');

echo json_encode($hangHoa, JSON_UNESCAPED_UNICODE);
?>
```

Kết quả trả về:

```json
{
    "maHang": "SP001",
    "tenHang": "Bàn phím",
    "soLuong": 10
}
```

## 5. Áp dụng RESTful API vào hệ thống Quản lý kho hàng mini

Trong hệ thống Quản lý kho hàng mini, API có thể được sử dụng để cung cấp dữ liệu hàng hóa cho các ứng dụng hoặc giao diện khác.

Ví dụ, xây dựng các endpoint quản lý hàng hóa:

| Phương thức | Endpoint | Chức năng |
|---|---|---|
| GET | `/api/hanghoa` | Lấy danh sách hàng hóa |
| GET | `/api/hanghoa/SP001` | Lấy thông tin một mặt hàng |
| POST | `/api/hanghoa` | Thêm hàng hóa |
| PUT | `/api/hanghoa/SP001` | Cập nhật hàng hóa |
| DELETE | `/api/hanghoa/SP001` | Xóa hàng hóa |

Các endpoint trên là thiết kế đề xuất cho hệ thống. Khi triển khai bằng PHP, cần xây dựng mã xử lý yêu cầu, kết nối MySQL và trả về dữ liệu JSON tương ứng.

## 6. Công cụ kiểm thử API

Có thể sử dụng Postman hoặc cURL để gửi yêu cầu HTTP và kiểm tra kết quả API.

Một số nội dung cần kiểm thử:

- Gửi GET để kiểm tra danh sách hàng hóa.
- Gửi POST để kiểm tra chức năng thêm hàng hóa.
- Gửi PUT để kiểm tra chức năng cập nhật.
- Gửi DELETE để kiểm tra chức năng xóa.
- Kiểm tra dữ liệu JSON và mã trạng thái HTTP trả về.

## 7. Kết luận

API giúp các ứng dụng trao đổi dữ liệu với nhau một cách thống nhất. Việc áp dụng RESTful API vào hệ thống Quản lý kho hàng mini có thể hỗ trợ chia sẻ dữ liệu hàng hóa, mở rộng khả năng kết nối và phát triển hệ thống trong tương lai.