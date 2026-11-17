
<?php
session_start();

$loi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoTen = trim($_POST["ho_ten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $ngaySinh = $_POST["ngay_sinh"] ?? "";
    $soDienThoai = trim($_POST["so_dien_thoai"] ?? "");
    $gioiTinh = $_POST["gioi_tinh"] ?? "";
    $matKhau = $_POST["mat_khau"] ?? "";
    $xacNhan = $_POST["xac_nhan"] ?? "";

    if (
        $hoTen == "" || $email == "" || $ngaySinh == "" ||
        $soDienThoai == "" || $gioiTinh == "" ||
        $matKhau == "" || $xacNhan == ""
    ) {
        $loi = "Vui lòng nhập đầy đủ thông tin!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi = "Email không hợp lệ!";
    } elseif (!preg_match("/^[0-9]{10,11}$/", $soDienThoai)) {
        $loi = "Số điện thoại phải có 10 hoặc 11 chữ số!";
    } elseif (!in_array($gioiTinh, ["Nam", "Nữ"])) {
        $loi = "Vui lòng chọn giới tính hợp lệ!";
    } elseif (
        !DateTime::createFromFormat('!Y-m-d', $ngaySinh) ||
        $ngaySinh > date("Y-m-d")
    ) {
        $loi = "Ngày sinh không hợp lệ!";
    } elseif (strlen($matKhau) < 6) {
        $loi = "Mật khẩu phải có ít nhất 6 ký tự!";
    } elseif ($matKhau !== $xacNhan) {
        $loi = "Mật khẩu xác nhận không khớp!";
    } else {
        $_SESSION["tai_khoan"] = [
            "ho_ten" => $hoTen,
            "email" => $email,
            "ngay_sinh" => $ngaySinh,
            "so_dien_thoai" => $soDienThoai,
            "gioi_tinh" => $gioiTinh,
            "mat_khau" => password_hash($matKhau, PASSWORD_DEFAULT)
        ];

        $_SESSION["thong_bao"] = "Đăng ký tài khoản thành công!";

        header("Location: dang_nhap.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Mini Warehouse</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="brand-icon">MW</div>

        <div class="sub-title">MINI WAREHOUSE</div>

        <h2>Đăng ký tài khoản</h2>

        <p class="auth-description">
            Tạo tài khoản để sử dụng hệ thống quản lý kho hàng.
        </p>

        <?php if ($loi != ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($loi) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Họ và tên</label>
            <input type="text" name="ho_ten"
                   placeholder="Nhập họ và tên"
                   value="<?= htmlspecialchars($hoTen ?? "") ?>"
                   required>

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Nhập địa chỉ email"
                   value="<?= htmlspecialchars($email ?? "") ?>"
                   required>

            <label>Ngày sinh</label>
            <input type="date" name="ngay_sinh"
                   value="<?= htmlspecialchars($ngaySinh ?? "") ?>"
                   required>

            <label>Số điện thoại</label>
            <input type="tel" name="so_dien_thoai"
                   placeholder="Nhập số điện thoại"
                   value="<?= htmlspecialchars($soDienThoai ?? "") ?>"
                   maxlength="11"
                   required>

            <label>Giới tính</label>

            <div class="gender-group">
                <label>
                    <input type="radio" name="gioi_tinh"
                           value="Nam"
                           <?= (isset($gioiTinh) && $gioiTinh == "Nam") ? "checked" : "" ?>>
                    Nam
                </label>

                <label>
                    <input type="radio" name="gioi_tinh"
                           value="Nữ"
                           <?= (isset($gioiTinh) && $gioiTinh == "Nữ") ? "checked" : "" ?>>
                    Nữ
                </label>
            </div>

            <label>Mật khẩu</label>
            <input type="password" name="mat_khau"
                   placeholder="Tối thiểu 6 ký tự"
                   required>

            <label>Xác nhận mật khẩu</label>
            <input type="password" name="xac_nhan"
                   placeholder="Nhập lại mật khẩu"
                   required>

            <button type="submit" class="btn-primary auth-button">
                Đăng ký
            </button>

        </form>

        <div class="auth-switch">
            Đã có tài khoản?
            <a href="dang_nhap.php">Đăng nhập</a>
        </div>

        <a href="index.php" class="back-home">
            Quay lại trang chủ
        </a>

    </div>

</div>

</body>
</html>
