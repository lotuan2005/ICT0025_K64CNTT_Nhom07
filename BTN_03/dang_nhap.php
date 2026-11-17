
<?php
session_start();

$loi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $matKhau = $_POST["mat_khau"] ?? "";

    $taiKhoan = $_SESSION["tai_khoan"] ?? null;

    if ($email == "" || $matKhau == "") {

        $loi = "Vui lòng nhập đầy đủ thông tin!";

    } elseif (
        !$taiKhoan ||
        $email != $taiKhoan["email"] ||
        !password_verify($matKhau, $taiKhoan["mat_khau"])
    ) {

        $loi = "Email hoặc mật khẩu không chính xác!";

    } else {

        $_SESSION["dang_nhap"] = true;
        $_SESSION["ten_hien_thi"] = $taiKhoan["ho_ten"];

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập - Mini Warehouse</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="brand-icon">MW</div>

        <p class="sub-title">MINI WAREHOUSE</p>

        <h2>Đăng nhập</h2>

        <p class="auth-description">
            Chào mừng bạn quay trở lại!
            Vui lòng đăng nhập để tiếp tục.
        </p>

        <?php if ($loi != ""): ?>

            <div class="error-message">
                <?= htmlspecialchars($loi) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="dang_nhap.php">

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Nhập email của bạn"
                value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                required
            >

            <label for="mat_khau">Mật khẩu</label>

            <input
                type="password"
                id="mat_khau"
                name="mat_khau"
                placeholder="Nhập mật khẩu"
                required
            >

            <button type="submit" class="btn-primary auth-button">
                Đăng nhập →
            </button>

        </form>

        <p class="auth-switch">
            Chưa có tài khoản?
            <a href="dang_ky.php">Đăng ký ngay</a>
        </p>

        <a href="index.php" class="back-home">
            ← Quay lại trang chủ
        </a>

    </div>

</div>

</body>
</html>
