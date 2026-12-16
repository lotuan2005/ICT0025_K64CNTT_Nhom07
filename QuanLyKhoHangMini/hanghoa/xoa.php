
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được xóa hàng hóa
yeuCauVaiTro(['admin']);

// Chỉ tiếp nhận yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức yêu cầu không hợp lệ!');
}

// Kiểm tra CSRF Token
kiemTraCsrfToken();

// Nhận mã hàng dạng chuỗi
$maHang = trim($_POST['maHang'] ?? '');

if (
    $maHang === '' ||
    !preg_match('/^[A-Z0-9]{1,20}$/i', $maHang)
) {
    header('Location: index.php');
    exit;
}

try {

    // Lấy thông tin hàng hóa và ảnh
    $sql = "SELECT maHang, hinhAnh
            FROM hanghoa
            WHERE maHang = :maHang";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['maHang' => $maHang]);

    $hangHoa = $stmt->fetch();

    if (!$hangHoa) {
        throw new Exception('Hàng hóa không tồn tại!');
    }

    // Xóa hàng hóa
    $sql = "DELETE FROM hanghoa WHERE maHang = :maHang";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['maHang' => $maHang]);

    // Xóa ảnh sau khi xóa hàng hóa thành công
    if (!empty($hangHoa['hinhAnh'])) {

        $duongDanAnh = basename($hangHoa['hinhAnh']);
        $tepAnh = __DIR__ . '/../uploads/hanghoa/' . $duongDanAnh;

        if (is_file($tepAnh)) {
            unlink($tepAnh);
        }
    }

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        $thongBao = 'Không thể xóa hàng hóa này vì đã có trong phiếu nhập hoặc phiếu xuất!';
    } else {
        $thongBao = 'Đã xảy ra lỗi khi xóa hàng hóa!';
    }

} catch (Exception $e) {

    $thongBao = $e->getMessage();
}

$tieuDe = 'Không thể xóa hàng hóa';

require_once '../includes/header.php';
?>

<div class="thong-bao-loi">

    <h3>
        <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
    </h3>

    <p>Vui lòng kiểm tra lại thông tin hàng hóa.</p>

    <a href="index.php" class="nut">
        Quay lại danh sách
    </a>

</div>

<?php require_once '../includes/footer.php'; ?>
