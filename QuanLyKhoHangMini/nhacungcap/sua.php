
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được sửa nhà cung cấp
yeuCauVaiTro(['admin']);

$tieuDe = 'Sửa nhà cung cấp';
$thongBao = '';

$maNCC = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$maNCC || $maNCC <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin nhà cung cấp
$stmt = $conn->prepare(
    "SELECT * FROM nhacungcap WHERE maNCC = :maNCC"
);
$stmt->execute(['maNCC' => $maNCC]);

$ncc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ncc) {
    header('Location: index.php');
    exit;
}

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    // Kiểm tra dữ liệu đầu vào
    $duLieuHopLe =
        isset($_POST['tenNCC'], $_POST['sdt'], $_POST['email'], $_POST['diaChi']) &&
        is_string($_POST['tenNCC']) &&
        is_string($_POST['sdt']) &&
        is_string($_POST['email']) &&
        is_string($_POST['diaChi']);

    if (!$duLieuHopLe) {
        $thongBao = 'Dữ liệu gửi lên không hợp lệ!';
    } else {
        $tenNCC = trim($_POST['tenNCC']);
        $sdt = trim($_POST['sdt']);
        $email = trim($_POST['email']);
        $diaChi = trim($_POST['diaChi']);

        if ($tenNCC === '') {
            $thongBao = 'Vui lòng nhập tên nhà cung cấp!';
        } elseif (mb_strlen($tenNCC, 'UTF-8') > 150) {
            $thongBao = 'Tên nhà cung cấp không được vượt quá 150 ký tự!';
        } elseif ($sdt !== '' && !preg_match('/^[0-9+\s().-]{8,15}$/', $sdt)) {
            $thongBao = 'Số điện thoại không hợp lệ! Vui lòng nhập từ 8 đến 15 ký tự.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $thongBao = 'Địa chỉ email không hợp lệ!';
        } elseif (mb_strlen($email, 'UTF-8') > 100) {
            $thongBao = 'Email không được vượt quá 100 ký tự!';
        } elseif (mb_strlen($diaChi, 'UTF-8') > 255) {
            $thongBao = 'Địa chỉ không được vượt quá 255 ký tự!';
        } else {
            try {
                $sql = "UPDATE nhacungcap SET
                            tenNCC = :tenNCC,
                            sdt = :sdt,
                            email = :email,
                            diaChi = :diaChi
                        WHERE maNCC = :maNCC";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    'tenNCC' => $tenNCC,
                    'sdt' => $sdt,
                    'email' => $email,
                    'diaChi' => $diaChi,
                    'maNCC' => $maNCC
                ]);

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {
                error_log('Lỗi sửa nhà cung cấp: ' . $e->getMessage());
                $thongBao = 'Không thể cập nhật nhà cung cấp. Vui lòng thử lại!';
            }
        }
    }

    // Giữ lại dữ liệu khi có lỗi
    if ($duLieuHopLe) {
        $ncc['tenNCC'] = $tenNCC;
        $ncc['sdt'] = $sdt;
        $ncc['email'] = $email;
        $ncc['diaChi'] = $diaChi;
    }
}

// Tạo CSRF Token
$csrfToken = taoCsrfToken();

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Chỉnh sửa thông tin nhà cung cấp</h3>
</div>

<?php if ($thongBao !== ''): ?>
    <p class="thong-bao-loi">
        <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST" class="form-hang-hoa">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >

    <label>Mã nhà cung cấp</label>
    <input
        type="text"
        value="<?= htmlspecialchars(
            (string)$ncc['maNCC'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
        disabled
    >

    <label>Tên nhà cung cấp</label>
    <input
        type="text"
        name="tenNCC"
        value="<?= htmlspecialchars($ncc['tenNCC'], ENT_QUOTES, 'UTF-8') ?>"
        maxlength="150"
        required
    >

    <label>Số điện thoại</label>
    <input
        type="text"
        name="sdt"
        value="<?= htmlspecialchars($ncc['sdt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        maxlength="15"
    >

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($ncc['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        maxlength="100"
    >

    <label>Địa chỉ</label>
    <input
        type="text"
        name="diaChi"
        value="<?= htmlspecialchars($ncc['diaChi'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        maxlength="255"
    >

    <button type="submit" class="nut">
        <i class="fa-solid fa-floppy-disk"></i>
        Cập nhật nhà cung cấp
    </button>

    <a href="index.php" class="nut nut-sua">
        Quay lại
    </a>

</form>

<?php require_once '../includes/footer.php'; ?>
