
<?php
require_once 'includes/auth.php';
require_once 'config/ket_noi.php';

$thongBao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    $tenDangNhap = trim($_POST['tenDangNhap'] ?? '');
    $matKhau = $_POST['matKhau'] ?? '';

    $sql = "SELECT * FROM taikhoan
            WHERE tenDangNhap = :tenDangNhap";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        'tenDangNhap' => $tenDangNhap
    ]);

    $taiKhoan = $stmt->fetch();

    $matKhauHopLe = false;

    if ($taiKhoan) {
        $matKhauDaLuu = $taiKhoan['matKhau'];

        // Kiểm tra mật khẩu đã được băm
        $matKhauHopLe = password_verify(
            $matKhau,
            $matKhauDaLuu
        );

        // Hỗ trợ mật khẩu cũ dạng văn bản thường
        if (
            !$matKhauHopLe &&
            password_get_info($matKhauDaLuu)['algo'] === null
        ) {
            if (hash_equals($matKhauDaLuu, $matKhau)) {
                $matKhauHopLe = true;

                $matKhauMoi = password_hash(
                    $matKhau,
                    PASSWORD_DEFAULT
                );

                $sqlCapNhat = "UPDATE taikhoan
                               SET matKhau = :matKhau
                               WHERE maTK = :maTK";

                $stmtCapNhat = $conn->prepare($sqlCapNhat);
                $stmtCapNhat->execute([
                    'matKhau' => $matKhauMoi,
                    'maTK' => $taiKhoan['maTK']
                ]);
            }
        }
    }

    if ($matKhauHopLe) {

        // Tạo Session ID mới sau đăng nhập
        session_regenerate_id(true);

        $_SESSION['user_id'] = $taiKhoan['maTK'];
        $_SESSION['ho_ten'] = $taiKhoan['hoTen'];
        $_SESSION['vai_tro'] = $taiKhoan['vaiTro'];

        // Làm mới CSRF Token
        unset($_SESSION['csrf_token']);

        header('Location: index.php');
        exit;

    } else {
        $thongBao = 'Tên đăng nhập hoặc mật khẩu không đúng!';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản lý kho mini</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="trang-dang-nhap">
    <form method="POST" class="hop-dang-nhap">
        <h2>QUẢN LÝ KHO MINI</h2>
        <p>Đăng nhập vào hệ thống</p>

        <?php if ($thongBao): ?>
            <p class="thong-bao-loi">
                <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <!-- CSRF Token -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Tên đăng nhập</label>
        <input
            type="text"
            name="tenDangNhap"
            placeholder="Nhập tên đăng nhập"
            required
        >

        <label>Mật khẩu</label>
        <input
            type="password"
            name="matKhau"
            placeholder="Nhập mật khẩu"
            required
        >

        <button type="submit" class="nut-dang-nhap">
            Đăng nhập
        </button>
    </form>
</div>

</body>
</html>
