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

### 4. Thảo luận nhiệm vụ 4

Nhóm thống nhất lựa chọn một phương pháp xử lý trạng thái và một phương pháp tạo danh sách công việc để tích hợp vào project V0. Sau khi tích hợp, nhóm sẽ kiểm thử với trạng thái 1, 2, 9 và số lượng 0, 1, 5.

Kết quả tích hợp và kiểm thử cụ thể sẽ được cập nhật sau khi nhóm hoàn thành nhiệm vụ 4.