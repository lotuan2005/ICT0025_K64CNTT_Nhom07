# TÌM HIỂU CRUD VÀ ỨNG DỤNG TRONG QUẢN LÝ KHO HÀNG MINI

## 1. Khái niệm CRUD

CRUD là viết tắt của bốn thao tác cơ bản thường được sử dụng để quản lý dữ liệu trong các ứng dụng:

- **Create:** Thêm dữ liệu mới.
- **Read:** Đọc và hiển thị dữ liệu.
- **Update:** Cập nhật dữ liệu đã có.
- **Delete:** Xóa dữ liệu.

CRUD giúp người dùng thực hiện các thao tác quản lý dữ liệu thông qua giao diện ứng dụng.

## 2. Các thao tác CRUD trong PHP và MySQL

### 2.1. Create – Thêm dữ liệu

Thao tác Create dùng để thêm bản ghi mới vào cơ sở dữ liệu.

Ví dụ: Thêm một mặt hàng mới vào kho với các thông tin như mã hàng, tên hàng, đơn vị tính, đơn giá và số lượng.

Câu lệnh SQL:

```sql
INSERT INTO hanghoa (maHang, tenHang, donGia, soLuong)
VALUES ('SP001', 'Bàn phím', 150000, 10);
```

### 2.2. Read – Đọc dữ liệu

Thao tác Read dùng để truy vấn và hiển thị dữ liệu từ cơ sở dữ liệu.

Ví dụ: Hiển thị danh sách hàng hóa hiện có trong kho.

Câu lệnh SQL:

```sql
SELECT * FROM hanghoa;
```

### 2.3. Update – Cập nhật dữ liệu

Thao tác Update dùng để chỉnh sửa thông tin của bản ghi đã tồn tại.

Ví dụ: Cập nhật đơn giá hoặc số lượng của một mặt hàng.

Câu lệnh SQL:

```sql
UPDATE hanghoa
SET donGia = 180000, soLuong = 15
WHERE maHang = 'SP001';
```

### 2.4. Delete – Xóa dữ liệu

Thao tác Delete dùng để xóa bản ghi khỏi cơ sở dữ liệu.

Ví dụ: Xóa một mặt hàng không còn được quản lý trong kho.

Câu lệnh SQL:

```sql
DELETE FROM hanghoa
WHERE maHang = 'SP001';
```

Trong ứng dụng thực tế, cần kiểm tra dữ liệu liên quan trước khi xóa để tránh ảnh hưởng đến các phiếu nhập, phiếu xuất và lịch sử giao dịch.

## 3. Áp dụng CRUD vào hệ thống Quản lý kho hàng mini

Trong đề tài Quản lý kho hàng mini, CRUD được sử dụng để quản lý các dữ liệu như:

- **Hàng hóa:** Thêm mới, xem danh sách, sửa thông tin và xóa hàng hóa.
- **Loại hàng:** Quản lý danh mục và phân loại hàng hóa.
- **Nhà cung cấp:** Lưu trữ và cập nhật thông tin nhà cung cấp.
- **Phiếu nhập:** Quản lý các phiếu nhập hàng vào kho.
- **Phiếu xuất:** Quản lý các phiếu xuất hàng khỏi kho.

Các thao tác CRUD được thực hiện thông qua giao diện PHP và kết nối với cơ sở dữ liệu MySQL.

## 4. Kết luận

CRUD là nhóm thao tác cơ bản và quan trọng trong lập trình ứng dụng web. Việc vận dụng CRUD giúp hệ thống Quản lý kho hàng mini quản lý dữ liệu hàng hóa, nhà cung cấp, phiếu nhập và phiếu xuất một cách thuận tiện, có tổ chức.