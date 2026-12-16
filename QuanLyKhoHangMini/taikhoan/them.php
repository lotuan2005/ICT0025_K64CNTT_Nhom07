
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được tạo tài khoản
yeuCauVaiTro(['admin']);

$tieuDe = 'Thêm tài khoản';
$loi = '';

$tenDangNhap = '';
$hoTen = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    // Kiểm tra dữ liệu đầu vào
    $duLieuHopLe =
        isset($_POST['tenDangNhap'], $_POST['hoTen'], $_POST['matKhau'], $_POST['xacNhanMatKhau']) &&
        is_string($_POST['tenDangNhap']) &&
        is_string($_POST['hoTen']) &&
        is_string($_POST['matKhau']) &&
        is_string($_POST['xacNhanMatKhau']);

    if (!$duLieuHopLe) {
        $loi = 'Dữ liệu gửi lên không hợp lệ!';
    } else {
        $tenDangNhap = trim($_POST['tenDangNhap']);
        $hoTen = trim($_POST['hoTen']);
        $matKhau = $_POST['matKhau'];
        $xacNhanMatKhau = $_POST['xacNhanMatKhau'];

        if ($tenDangNhap === '' || $hoTen === '' || $matKhau === '') {
            $loi = 'Vui lòng nhập đầy đủ thông tin!';
        } elseif (mb_strlen($tenDangNhap, 'UTF-8') < 3) {
            $loi = 'Tên đăng nhập phải có ít nhất 3 ký tự!';
        } elseif (mb_strlen($tenDangNhap, 'UTF-8') > 50) {
            $loi = 'Tên đăng nhập không được vượt quá 50 ký tự!';
        } elseif (mb_strlen($hoTen, 'UTF-8') > 100) {
            $loi = 'Họ và tên không được vượt quá 100 ký tự!';
        } elseif (strlen($matKhau) < 6) {
            $loi = 'Mật khẩu phải có ít nhất 6 ký tự!';
        } elseif (strlen($matKhau) > 72) {
            $loi = 'Mật khẩu không được vượt quá 72 byte!';
        } elseif ($matKhau !== $xacNhanMatKhau) {
            $loi = 'Mật khẩu xác nhận không khớp!';
        } else {
            try {
                // Kiểm tra tên đăng nhập đã tồn tại
                $sqlKiemTra = "SELECT COUNT(*) FROM taikhoan
                               WHERE tenDangNhap = :tenDangNhap";

                $stmtKiemTra = $conn->prepare($sqlKiemTra);
                $stmtKiemTra->execute([
                    'tenDangNhap' => $tenDangNhap
                ]);

                if ($stmtKiemTra->fetchColumn() > 0) {
                    $loi = 'Tên đăng nhập đã tồn tại!';
                } else {
                    // Mã hóa mật khẩu
                    $matKhauMaHoa = password_hash(
                        $matKhau,
                        PASSWORD_DEFAULT
                    );

                    $sql = "INSERT INTO taikhoan
                            (tenDangNhap, matKhau, hoTen, vaiTro)
                            VALUES
                            (:tenDangNhap, :matKhau, :hoTen, 'nhanvien')";

                    $stmt = $conn->prepare($sql);

                    $stmt->execute([
                        'tenDangNhap' => $tenDangNhap,
                        'matKhau' => $matKhauMaHoa,
                        'hoTen' => $hoTen
                    ]);

                    header('Location: index.php');
                    exit;
                }

            } catch (PDOException $e) {
                error_log('Lỗi tạo tài khoản: ' . $e->getMessage());

                if ($e->getCode() === '23000') {
                    $loi = 'Tên đăng nhập đã tồn tại!';
                } else {
                    $loi = 'Không thể tạo tài khoản. Vui lòng thử lại!';
                }
            }
        }
    }
}

// Tạo CSRF Token
$csrfToken = taoCsrfToken();

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Thêm tài khoản nhân viên</h3>
</div>

<div class="khung-form">
    <?php if ($loi !== ''): ?>
        <div class="thong-bao-loi">
            <?= htmlspecialchars($loi, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="form-group">
            <label>Tên đăng nhập</label>
            <input
                type="text"
                name="tenDangNhap"
                value="<?= htmlspecialchars($tenDangNhap, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Nhập tên đăng nhập"
                minlength="3"
                maxlength="50"
                required
            >
        </div>

        <div class="form-group">
            <label>Họ và tên</label>
            <input
                type="text"
                name="hoTen"
                value="<?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Nhập họ và tên nhân viên"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input
                type="password"
                name="matKhau"
                placeholder="Nhập mật khẩu (ít nhất 6 ký tự)"
                minlength="6"
                maxlength="72"
                required
            >
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu</label>
            <input
                type="password"
                name="xacNhanMatKhau"
                placeholder="Nhập lại mật khẩu"
                minlength="6"
                maxlength="72"
                required
            >
        </div>

        <div class="form-group">
            <label>Vai trò</label>
            <input type="text" value="Nhân viên" disabled>
        </div>

        <div class="nhom-nut">
            <button type="submit" class="nut nut-them">
                Tạo tài khoản
            </button>

            <a href="index.php" class="nut nut-phu">
                Quay lại
            </a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
