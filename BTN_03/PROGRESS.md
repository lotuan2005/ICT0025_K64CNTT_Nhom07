# BÁO CÁO TIẾN ĐỘ PROJECT FORM
## Bài tập 03: Xây dựng tiện ích đăng nhập và đăng ký

### 1. Thông tin chung

- **Nhóm:** 07
- **Tên project:** Form
- **Chủ đề:** Xây dựng tiện ích đăng nhập và đăng ký tài khoản.
- **Ngôn ngữ lập trình:** PHP.
- **Công nghệ sử dụng:** HTML, CSS, PHP Session.
- **Công cụ thực hiện:** Visual Studio Code, XAMPP, GitHub Desktop.
- **Môi trường chạy chương trình:** Apache trên XAMPP.

### 2. Mục tiêu project

Xây dựng một tiện ích đăng nhập và đăng ký tài khoản bằng PHP với giao diện thân thiện, dễ sử dụng và có khả năng kiểm tra thông tin người dùng nhập vào.

Các chức năng chính:

- Hiển thị trang chủ của project.
- Đăng ký tài khoản mới.
- Nhập thông tin cá nhân gồm họ tên, email, ngày sinh, số điện thoại và giới tính.
- Nhập mật khẩu và xác nhận mật khẩu.
- Kiểm tra tính hợp lệ của dữ liệu đăng ký.
- Đăng nhập bằng email và mật khẩu đã đăng ký.
- Kiểm tra thông tin đăng nhập.
- Sử dụng Session để lưu thông tin tài khoản trong quá trình chạy chương trình.
- Hiển thị thông báo khi đăng ký hoặc đăng nhập thành công, thất bại.

### 3. Cấu trúc project

Project được tổ chức thành các tệp chính:

- `index.php`: Trang chủ, hiển thị giao diện chính và trạng thái đăng nhập.
- `dang_nhap.php`: Hiển thị biểu mẫu và xử lý chức năng đăng nhập.
- `dang_ky.php`: Hiển thị biểu mẫu và xử lý chức năng đăng ký tài khoản.
- `style.css`: Định dạng giao diện, màu sắc, bố cục và các thành phần biểu mẫu.
- `PROGRESS.md`: Ghi lại tiến độ thực hiện, phân công công việc, kết quả thảo luận và kiểm thử.

### 4. Phân công công việc

Nhóm chia thành hai cặp, mỗi cặp phụ trách một chức năng chính của project.

**Cặp 1: Xây dựng chức năng đăng nhập**

- **Lò Văn Hảo:** Phụ trách xây dựng giao diện đăng nhập, các trường nhập email và mật khẩu, xử lý thông tin đăng nhập.
- **Si Vi Xay Vong Say:** Phối hợp xây dựng chức năng đăng nhập, kiểm tra thông tin tài khoản và kiểm thử các trường hợp đăng nhập đúng, sai.

**Cặp 2: Xây dựng chức năng đăng ký**

- **Lò Minh Tuân (Nhóm trưởng):** Phụ trách xây dựng chức năng đăng ký, xử lý thông tin người dùng nhập vào, kiểm tra dữ liệu và tích hợp các thành phần của project.
- **Pi Pu Xông Xay Ko:** Phối hợp xây dựng giao diện đăng ký, bổ sung các trường thông tin, kiểm tra dữ liệu đầu vào và kiểm thử chức năng đăng ký.

**Công việc chung của nhóm:**

- Cùng thảo luận và thống nhất ý tưởng, giao diện và cách thức hoạt động của project.
- Tích hợp chức năng đăng nhập, đăng ký với trang chủ.
- Kiểm tra sự liên kết giữa các trang PHP và tệp CSS.
- Kiểm thử, phát hiện và sửa lỗi trong quá trình thực hiện.
- Nhóm trưởng tổng hợp tiến độ và chuẩn bị sản phẩm để nộp.

### 5. Kết quả thảo luận và thống nhất

Sau khi trao đổi, nhóm thống nhất xây dựng project theo hướng đơn giản, dễ sử dụng và có giao diện riêng, không sao chép hoàn toàn mẫu của giảng viên.

Các nội dung đã thống nhất:

- Xây dựng trang chủ làm nơi điều hướng đến đăng nhập và đăng ký.
- Thiết kế giao diện đăng nhập và đăng ký riêng biệt.
- Biểu mẫu đăng ký gồm họ tên, email, ngày sinh, số điện thoại, giới tính, mật khẩu và xác nhận mật khẩu.
- Kiểm tra các trường thông tin bắt buộc trước khi xử lý.
- Kiểm tra định dạng email và số điện thoại.
- Kiểm tra ngày sinh, mật khẩu và xác nhận mật khẩu.
- Sử dụng PHP Session để lưu thông tin tài khoản tạm thời.
- Sử dụng `password_hash()` để băm mật khẩu và `password_verify()` để kiểm tra mật khẩu khi đăng nhập.
- Sử dụng CSS để thiết kế giao diện thống nhất giữa các trang.
- Trong phạm vi phiên bản hiện tại, nhóm chưa sử dụng cơ sở dữ liệu MySQL.

### 6. Tiến độ thực hiện

**Công việc 1: Tạo cấu trúc project**

- Tạo thư mục project `Form`.
- Tạo các tệp `index.php`, `dang_nhap.php`, `dang_ky.php` và `style.css`.
- Thiết lập môi trường chạy PHP bằng XAMPP.

**Công việc 2: Xây dựng chức năng đăng ký**

- Thiết kế biểu mẫu đăng ký tài khoản.
- Bổ sung các trường thông tin cá nhân.
- Xử lý dữ liệu được gửi từ biểu mẫu bằng PHP.
- Kiểm tra thông tin bắt buộc và định dạng dữ liệu.
- Kiểm tra mật khẩu và xác nhận mật khẩu.
- Băm mật khẩu trước khi lưu thông tin tài khoản vào Session.

**Công việc 3: Xây dựng chức năng đăng nhập**

- Thiết kế biểu mẫu đăng nhập.
- Xây dựng các trường nhập email và mật khẩu.
- Kiểm tra thông tin tài khoản được đăng ký.
- Kiểm tra mật khẩu bằng `password_verify()`.
- Hiển thị thông báo phù hợp khi đăng nhập thành công hoặc thất bại.

**Công việc 4: Tích hợp và hoàn thiện giao diện**

- Liên kết các trang đăng nhập, đăng ký và trang chủ.
- Sử dụng chung tệp `style.css`.
- Kiểm tra đường dẫn và tên các tệp.
- Điều chỉnh bố cục để giao diện thống nhất.

**Công việc 5: Kiểm thử project**

- Chạy chương trình trên XAMPP.
- Kiểm tra chức năng đăng ký.
- Kiểm tra chức năng đăng nhập.
- Kiểm tra các trường hợp nhập dữ liệu không hợp lệ.
- Sửa lỗi giao diện và lỗi xử lý nếu có.

### 7. Bảng kiểm thử

| STT | Chức năng | Dữ liệu kiểm thử | Kết quả mong đợi |
|---|---|---|---|
| 1 | Đăng ký tài khoản | Nhập đầy đủ thông tin hợp lệ | Đăng ký thành công |
| 2 | Kiểm tra thông tin bắt buộc | Bỏ trống một hoặc nhiều trường | Hiển thị thông báo lỗi |
| 3 | Kiểm tra email | Nhập email sai định dạng | Hiển thị thông báo email không hợp lệ |
| 4 | Kiểm tra số điện thoại | Nhập số điện thoại không đúng định dạng | Hiển thị thông báo lỗi |
| 5 | Kiểm tra ngày sinh | Nhập ngày sinh trong tương lai | Không cho phép đăng ký |
| 6 | Kiểm tra mật khẩu | Nhập mật khẩu dưới 6 ký tự | Hiển thị thông báo lỗi |
| 7 | Xác nhận mật khẩu | Hai mật khẩu không trùng nhau | Hiển thị thông báo không khớp |
| 8 | Đăng nhập thành công | Nhập đúng email và mật khẩu đã đăng ký | Đăng nhập thành công |
| 9 | Đăng nhập thất bại | Nhập sai email hoặc mật khẩu | Hiển thị thông báo đăng nhập thất bại |
| 10 | Điều hướng trang | Chuyển qua lại giữa trang chủ, đăng nhập và đăng ký | Các trang hiển thị đúng |

**Kết quả kiểm thử thực tế:** Nhóm cập nhật sau khi chạy chương trình và kiểm tra từng trường hợp. Không đánh dấu đạt nếu chưa kiểm thử.

### 8. Khó khăn và hướng khắc phục

**Khó khăn gặp phải:**

- Ban đầu còn khó khăn trong việc tổ chức và liên kết các tệp PHP.
- Giao diện chưa đồng nhất do tên class trong HTML và CSS chưa khớp nhau.
- Cần xử lý việc lưu thông tin tài khoản và kiểm tra mật khẩu bằng Session.
- Phải kiểm tra nhiều trường hợp dữ liệu đầu vào khác nhau.
- Trong quá trình tích hợp, cần đảm bảo các trang sử dụng đúng đường dẫn và tệp CSS.

**Hướng khắc phục:**

- Kiểm tra lại cấu trúc thư mục và đường dẫn các tệp.
- Đồng bộ tên class giữa HTML và CSS.
- Kiểm tra thứ tự khởi tạo Session trong các trang PHP.
- Chia nhỏ chức năng để kiểm thử riêng trước khi tích hợp.
- Chạy lại chương trình sau mỗi lần chỉnh sửa để phát hiện lỗi.

### 9. Kết luận

Nhóm đã triển khai project Form với mục tiêu xây dựng tiện ích đăng nhập và đăng ký tài khoản bằng PHP. Công việc được chia thành hai cặp phụ trách hai chức năng chính, sau đó tích hợp thành một project thống nhất.

Sản phẩm sử dụng HTML, CSS để xây dựng giao diện, PHP để xử lý dữ liệu và Session để lưu thông tin tài khoản tạm thời. Nhóm tiếp tục kiểm thử, khắc phục các lỗi còn tồn tại và hoàn thiện sản phẩm trước khi nộp bài.