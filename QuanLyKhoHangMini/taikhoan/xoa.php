
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được xóa tài khoản
yeuCauVaiTro(['admin']);

// Chỉ cho phép xóa bằng phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Kiểm tra CSRF Token
kiemTraCsrfToken();

$maTK = filter_input(INPUT_POST, 'maTK', FILTER_VALIDATE_INT);

if (!$maTK || $maTK <= 0) {
    header('Location: index.php');
    exit;
}

// Không cho xóa tài khoản đang đăng nhập
if ($maTK == $_SESSION['user_id']) {
    $_SESSION['thong_bao_tk'] = 'Không thể xóa tài khoản đang đăng nhập!';
    header('Location: index.php');
    exit;
}

try {
    $conn->beginTransaction();

    // Lấy thông tin tài khoản
    $sql = "SELECT maTK, vaiTro
            FROM taikhoan
            WHERE maTK = :maTK
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['maTK' => $maTK]);

    $taiKhoan = $stmt->fetch();

    if (!$taiKhoan) {
        throw new Exception('Tài khoản không tồn tại!');
    }

    // Không cho xóa Admin cuối cùng
    if ($taiKhoan['vaiTro'] === 'admin') {
        $sql = "SELECT COUNT(*)
                FROM taikhoan
                WHERE vaiTro = 'admin'";

        $soAdmin = $conn->query($sql)->fetchColumn();

        if ($soAdmin <= 1) {
            throw new Exception('Không thể xóa Admin cuối cùng!');
        }
    }

    // Kiểm tra phiếu nhập
    $sql = "SELECT COUNT(*)
            FROM phieunhap
            WHERE maTK = :maTK";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['maTK' => $maTK]);

    $soPhieuNhap = $stmt->fetchColumn();

    // Kiểm tra phiếu xuất
    $sql = "SELECT COUNT(*)
            FROM phieuxuat
            WHERE maTK = :maTK";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['maTK' => $maTK]);

    $soPhieuXuat = $stmt->fetchColumn();

    if ($soPhieuNhap > 0 || $soPhieuXuat > 0) {
        throw new Exception(
            'Không thể xóa tài khoản đã lập phiếu nhập hoặc phiếu xuất!'
        );
    }

    // Xóa tài khoản
    $sql = "DELETE FROM taikhoan
            WHERE maTK = :maTK";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['maTK' => $maTK]);

    $conn->commit();

    $_SESSION['thong_bao_tk'] = 'Xóa tài khoản thành công!';

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    $_SESSION['thong_bao_tk'] = $e->getMessage();
}

header('Location: index.php');
exit;
