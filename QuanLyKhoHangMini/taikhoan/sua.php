
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được sửa tài khoản
yeuCauVaiTro(['admin']);

$tieuDe = 'Sửa tài khoản';
$loi = '';

$maTK = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$maTK || $maTK <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin tài khoản
$sql = "SELECT maTK, tenDangNhap, hoTen, vaiTro
        FROM taikhoan
        WHERE maTK = :maTK";

$stmt = $conn->prepare($sql);
$stmt->execute(['maTK' => $maTK]);

$taiKhoan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$taiKhoan) {
    $_SESSION['thong_bao_tk'] = 'Tài khoản không tồn tại!';
    header('Location: index.php');
    exit;
}

$tenDangNhap = $taiKhoan['tenDangNhap'];
$hoTen = $taiKhoan['hoTen'];

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    // Kiểm tra dữ liệu đầu vào
    $duLieuHopLe =
        isset($_POST['tenDangNhap'], $_POST['hoTen'],
              $_POST['matKhau'], $_POST['xacNhanMatKhau']) &&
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

        if ($tenDangNhap === '' || $hoTen === '') {
            $loi = 'Vui lòng nhập đầy đủ tên đăng nhập và họ tên!';
        } elseif (mb_strlen($tenDangNhap, 'UTF-8') < 3) {
            $loi = 'Tên đăng nhập phải có ít nhất 3 ký tự!';
        } elseif (mb_strlen($tenDangNhap, 'UTF-8') > 50) {
            $loi = 'Tên đăng nhập không được vượt quá 50 ký tự!';
        } elseif (mb_strlen($hoTen, 'UTF-8') > 100) {
            $loi = 'Họ và tên không được vượt quá 100 ký tự!';
        } elseif ($matKhau !== '' && strlen($matKhau) < 6) {
            $loi = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
        } elseif ($matKhau !== '' && strlen($matKhau) > 72) {
            $loi = 'Mật khẩu mới không được vượt quá 72 byte!';
        } elseif ($matKhau !== $xacNhanMatKhau) {
            $loi = 'Mật khẩu xác nhận không khớp!';
        } else {
            try {
                // Kiểm tra tên đăng nhập trùng
                $sqlKiemTra = "SELECT COUNT(*)
                               FROM taikhoan
                               WHERE tenDangNhap = :tenDangNhap
                               AND maTK != :maTK";

                $stmtKiemTra = $conn->prepare($sqlKiemTra);

                $stmtKiemTra->execute([
                    'tenDangNhap' => $tenDangNhap,
                    'maTK' => $maTK
                ]);

                if ($stmtKiemTra->fetchColumn() > 0) {
                    $loi = 'Tên đăng nhập đã được sử dụng!';
                } else {

                    // Nếu có nhập mật khẩu mới thì cập nhật mật khẩu
                    if ($matKhau !== '') {

                        $matKhauMaHoa = password_hash(
                            $matKhau,
                            PASSWORD_DEFAULT
                        );

                        if ($matKhauMaHoa === false) {
                            throw new RuntimeException(
                                'Không thể mã hóa mật khẩu.'
                            );
                        }

                        $sqlCapNhat = "UPDATE taikhoan
                                       SET tenDangNhap = :tenDangNhap,
                                           hoTen = :hoTen,
                                           matKhau = :matKhau
                                       WHERE maTK = :maTK";

                        $stmtCapNhat = $conn->prepare($sqlCapNhat);

                        $stmtCapNhat->execute([
                            'tenDangNhap' => $tenDangNhap,
                            'hoTen' => $hoTen,
                            'matKhau' => $matKhauMaHoa,
                            'maTK' => $maTK
                        ]);

                    } else {

                        // Không đổi mật khẩu
                        $sqlCapNhat = "UPDATE taikhoan
                                       SET tenDangNhap = :tenDangNhap,
                                           hoTen = :hoTen
                                       WHERE maTK = :maTK";

                        $stmtCapNhat = $conn->prepare($sqlCapNhat);

                        $stmtCapNhat->execute([
                            'tenDangNhap' => $tenDangNhap,
                            'hoTen' => $hoTen,
                            'maTK' => $maTK
                        ]);
                    }

                    $_SESSION['thong_bao_tk'] =
                        'Cập nhật tài khoản thành công!';

                    header('Location: index.php');
                    exit;
                }

            } catch (PDOException $e) {
                error_log('Lỗi sửa tài khoản: ' . $e->getMessage());

                if ($e->getCode() === '23000') {
                    $loi = 'Tên đăng nhập đã được sử dụng!';
                } else {
                    $loi = 'Không thể cập nhật tài khoản. Vui lòng thử lại!';
                }

            } catch (RuntimeException $e) {
                error_log('Lỗi mã hóa mật khẩu: ' . $e->getMessage());
                $loi = 'Không thể cập nhật mật khẩu. Vui lòng thử lại!';
            }
        }
    }
}

// Tạo CSRF Token
$csrfToken = taoCsrfToken();

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Sửa thông tin tài khoản</h3>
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
            <label>Mã tài khoản</label>
            <input
                type="text"
                value="<?= (int)$taiKhoan['maTK'] ?>"
                disabled
            >
        </div>

        <div class="form-group">
            <label>Tên đăng nhập</label>
            <input
                type="text"
                name="tenDangNhap"
                value="<?= htmlspecialchars($tenDangNhap, ENT_QUOTES, 'UTF-8') ?>"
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
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label>Mật khẩu mới</label>
            <input
                type="password"
                name="matKhau"
                placeholder="Để trống nếu không muốn đổi mật khẩu"
                minlength="6"
                maxlength="72"
            >
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu mới</label>
            <input
                type="password"
                name="xacNhanMatKhau"
                placeholder="Nhập lại mật khẩu mới"
                maxlength="72"
            >
        </div>

        <div class="form-group">
            <label>Vai trò</label>
            <input
                type="text"
                value="<?= $taiKhoan['vaiTro'] === 'admin' ? 'Quản trị viên' : 'Nhân viên' ?>"
                disabled
            >
        </div>

        <div class="nhom-nut">
            <button type="submit" class="nut nut-them">
                Lưu thay đổi
            </button>

            <a href="index.php" class="nut nut-phu">
                Quay lại
            </a>
        </div>

    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
