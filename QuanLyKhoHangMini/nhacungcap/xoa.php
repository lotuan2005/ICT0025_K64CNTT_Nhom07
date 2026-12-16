
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được xóa nhà cung cấp
yeuCauVaiTro(['admin']);

// Chỉ cho phép xóa bằng phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Kiểm tra CSRF Token
kiemTraCsrfToken();

$maNCC = filter_input(INPUT_POST, 'maNCC', FILTER_VALIDATE_INT);

if (!$maNCC || $maNCC <= 0) {
    header('Location: index.php');
    exit;
}

// Kiểm tra nhà cung cấp có tồn tại không
$stmt = $conn->prepare(
    "SELECT maNCC FROM nhacungcap WHERE maNCC = :maNCC"
);
$stmt->execute(['maNCC' => $maNCC]);

if (!$stmt->fetch()) {
    header('Location: index.php');
    exit;
}

try {
    // Xóa nhà cung cấp
    $stmt = $conn->prepare(
        "DELETE FROM nhacungcap WHERE maNCC = :maNCC"
    );

    $stmt->execute(['maNCC' => $maNCC]);

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    // Nhà cung cấp đã được sử dụng trong phiếu nhập
    if ($e->getCode() === '23000') {
        $tieuDe = 'Không thể xóa nhà cung cấp';

        require_once '../includes/header.php';
        ?>

        <div class="thong-bao-loi">
            Không thể xóa nhà cung cấp này vì đã được sử dụng
            trong phiếu nhập hàng.
        </div>

        <a href="index.php" class="nut nut-sua">
            Quay lại danh sách
        </a>

        <?php
        require_once '../includes/footer.php';
        exit;
    }

    throw $e;
}
