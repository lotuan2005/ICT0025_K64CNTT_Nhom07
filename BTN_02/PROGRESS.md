# PROGRESS.md
# BÁO CÁO TIẾN ĐỘ VÀ KẾT QUẢ THỰC HIỆN BÀI TẬP NHÓM

**Nhóm:** 07  

## I. PHÂN CÔNG CÔNG VIỆC VÀ ĐÓNG GÓP

- **Lò Minh Tuân (Nhóm trưởng):** Phụ trách if/else, for; điều phối nhóm, tổng hợp báo cáo và quản lý GitHub.
- **Lò Văn Hảo:** Phối hợp thực hiện, kiểm thử và giải thích if/else, for.
- **Pi Pu Xông Xay Ko:** Phụ trách switch, while; xây dựng và kiểm thử chương trình.
- **Vong Xay Si Vi Xay:** Phối hợp kiểm thử, giải thích break và điều kiện dừng của vòng lặp.

**Chia nhóm:** Cặp 1 gồm Lò Minh Tuân và Lò Văn Hảo; cặp 2 gồm Pi Pu Xông Xay Ko và Vong Xay Si Vi Xay. Các thành viên cùng trao đổi, kiểm tra và hoàn thiện bài tập.

## II. KẾT QUẢ THẢO LUẬN CỦA NHÓM

### 1. Thảo luận nhiệm vụ 1

**Đối với ví dụ A – if/else:**

Nhóm thống nhất rằng chương trình kiểm tra điều kiện theo thứ tự từ trên xuống dưới. Điểm 8 thỏa mãn điều kiện đầu tiên nên được xếp loại Giỏi. Điểm 6.5 không thỏa mãn điều kiện đầu tiên nhưng thỏa mãn điều kiện tiếp theo nên được xếp loại Khá. Điểm 5 không thỏa mãn hai điều kiện trên nên thuộc nhánh else.

**Đối với ví dụ B – switch:**

Nhóm xác định default là nhánh được thực hiện khi không có case nào phù hợp với giá trị cần kiểm tra. Lệnh break dùng để kết thúc việc thực hiện cấu trúc switch sau khi một case được chọn. Nếu bỏ break sau case 2, chương trình tiếp tục chạy câu lệnh trong default và có thể in ra cả hai nội dung.

**Đối với ví dụ C – for:**

Nhóm nhận thấy điều kiện `$i <= 5` cho phép vòng lặp chạy 5 lần, in ra các số từ 1 đến 5 và giá trị `$i` sau vòng lặp là 6. Khi thay bằng `$i < 5`, vòng lặp chỉ chạy 4 lần, in ra từ 1 đến 4 và giá trị `$i` sau vòng lặp là 5.

**Đối với ví dụ D – while:**

Nhóm xác định vòng lặp bắt đầu từ `$n = 10`, mỗi lần lặp giảm 3 đơn vị. Chương trình in ra 10, 7, 4, 1; thực hiện 4 lần và kết thúc khi `$n = -2`. Nếu đổi phép trừ thành phép cộng, giá trị `$n` tăng liên tục, điều kiện `$n > 0` luôn đúng nên vòng lặp không dừng.

### 2. Thảo luận nhiệm vụ 2

Nhóm đã xây dựng hai cách xử lý nhãn trạng thái bằng if/elseif/else và switch.

Kết quả thống nhất:

- Trạng thái 1 hiển thị Mới tạo.
- Trạng thái 2 hiển thị Đang xử lý.
- Trạng thái 9 hiển thị Không xác định.

Nhóm nhận thấy cả hai cách đều cho kết quả giống nhau. Cấu trúc if/elseif/else phù hợp khi kiểm tra các điều kiện, còn switch thuận tiện khi so sánh một biến với nhiều giá trị cụ thể. Lệnh break giúp tránh thực hiện tiếp các nhánh không mong muốn.

### 3. Thảo luận nhiệm vụ 3

Nhóm đã thực hiện yêu cầu in danh sách công việc bằng hai vòng lặp for và while.

Kết quả thống nhất:

- Với `$soLuong = 0`: Không in dòng công việc nào.
- Với `$soLuong = 1`: In Công việc 1.
- Với `$soLuong = 5`: In từ Công việc 1 đến Công việc 5.

Nhóm xác định giá trị khởi tạo là `$i = 1`, điều kiện tiếp tục là `$i <= $soLuong` và bước tăng là `$i++`. Vòng lặp dừng khi `$i` lớn hơn `$soLuong`.

Hai cách sử dụng for và while cho kết quả tương đương nếu được viết đúng điều kiện và bước tăng.

### 4. Thực hiện nhiệm vụ 4 – Tích hợp và kiểm thử

#### 4.1. Nội dung tích hợp

Nhóm lựa chọn hai cách thực hiện đã xây dựng ở nhiệm vụ 2 và nhiệm vụ 3:

- Sử dụng cấu trúc `if/elseif/else` để hiển thị nhãn trạng thái.
- Sử dụng vòng lặp `for` để hiển thị danh sách công việc.

Hai đoạn code được kết hợp vào cùng một file PHP có tên `tichhop.php`. Chương trình sử dụng hai biến `$trangThai` và `$soLuong`, không yêu cầu kết nối cơ sở dữ liệu hoặc lưu trữ dữ liệu lâu dài.

#### 4.2. Mã nguồn chương trình tích hợp

```php
<?php
$trangThai = 1;
$soLuong = 5;

// Hien thi nhan trang thai
echo "<h3>Trang thai:</h3>";

if ($trangThai == 1) {
    echo "Mới tạo";
} elseif ($trangThai == 2) {
    echo "Đang xử lý";
} else {
    echo "Không xác định";
}

// Hien thi danh sach cong viec
echo "<h3>Danh sach cong viec:</h3>";

for ($i = 1; $i <= $soLuong; $i++) {
    echo "Công việc " . $i . "<br>";
}
?>
```

#### 4.3. Kết quả mong đợi

Với `$trangThai = 1` và `$soLuong = 5`, chương trình hiển thị:

```text
Trang thai:
Mới tạo

Danh sach cong viec:
Công việc 1
Công việc 2
Công việc 3
Công việc 4
Công việc 5
```

#### 4.4. Kiểm thử chương trình

**Kiểm thử chức năng hiển thị trạng thái:**

| Giá trị đầu vào | Kết quả mong đợi |
|---|---|
| `$trangThai = 1` | Mới tạo |
| `$trangThai = 2` | Đang xử lý |
| `$trangThai = 9` | Không xác định |

**Kiểm thử chức năng hiển thị danh sách công việc:**

| Giá trị đầu vào | Kết quả mong đợi |
|---|---|
| `$soLuong = 0` | Không hiển thị công việc nào |
| `$soLuong = 1` | Công việc 1 |
| `$soLuong = 5` | Công việc 1 đến Công việc 5 |

Sau khi chạy chương trình, nhóm đối chiếu kết quả thực tế với kết quả mong đợi và ghi nhận trường hợp đạt hoặc chưa đạt.

#### 4.5. Kiểm tra điều kiện dừng

Vòng lặp `for` bắt đầu với `$i = 1`, tiếp tục thực hiện khi `$i <= $soLuong` và tăng `$i` thêm 1 sau mỗi lần lặp.

Khi `$i` lớn hơn `$soLuong`, điều kiện không còn đúng và vòng lặp kết thúc. Với `$soLuong = 0`, điều kiện ban đầu không thỏa mãn nên vòng lặp không thực hiện lần nào.

#### 4.6. Cập nhật GitHub

Sau khi hoàn thành các phần việc, các thành viên thực hiện commit và push mã nguồn lên repository chung. Nhóm trưởng thực hiện Fetch/Pull để cập nhật những thay đổi mới nhất, sau đó kiểm tra lại các file và nội dung báo cáo.

## III. KHÓ KHĂN VÀ HƯỚNG KHẮC PHỤC

- Cần thống nhất cách viết code để các chức năng có thể tích hợp và hoạt động cùng nhau.
- Cần kiểm tra điều kiện của vòng lặp để tránh lặp vô hạn hoặc thiếu phần tử.
- Khi làm việc nhóm trên GitHub, các thành viên cần cập nhật phiên bản mới nhất trước khi chỉnh sửa để hạn chế xung đột mã nguồn.
- Nhóm sử dụng các giá trị đầu vào khác nhau để kiểm tra hoạt động của chương trình và phát hiện lỗi.

## IV. KẾT LUẬN

Qua bài tập, các thành viên đã ôn tập và vận dụng được các cấu trúc điều kiện if/else, switch và vòng lặp for, while trong PHP. Nhóm hiểu được cách lựa chọn cấu trúc phù hợp, cách kiểm soát điều kiện dừng và phối hợp làm việc thông qua GitHub.

Chương trình tích hợp kết hợp chức năng hiển thị nhãn trạng thái và danh sách công việc trong cùng một file PHP, giúp vận dụng kiến thức đã học vào một chương trình hoàn chỉnh.