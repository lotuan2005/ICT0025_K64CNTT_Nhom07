
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được sửa hàng hóa
yeuCauVaiTro(['admin']);

$tieuDe = 'Sửa hàng hóa';
$thongBao = '';

// Nhận mã hàng dạng chuỗi
$maHang = trim($_GET['id'] ?? '');

if (
    $maHang === '' ||
    !preg_match('/^[A-Z0-9]{1,20}$/i', $maHang)
) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin hàng hóa
$sql = "SELECT * FROM hanghoa WHERE maHang = :maHang";
$stmt = $conn->prepare($sql);
$stmt->execute(['maHang' => $maHang]);

$hangHoa = $stmt->fetch();

if (!$hangHoa) {
    header('Location: index.php');
    exit;
}

// Lấy danh sách loại hàng
$danhSachLoai = $conn->query(
    "SELECT * FROM loaihang ORDER BY maLoai"
)->fetchAll();

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    $tenHang = trim($_POST['tenHang'] ?? '');
    $maLoai = $_POST['maLoai'] ?? '';
    $donViTinh = trim($_POST['donViTinh'] ?? '');
    $donGia = $_POST['donGia'] ?? '';
    $soLuong = $_POST['soLuong'] ?? '';
    $mucTonToiThieu = $_POST['mucTonToiThieu'] ?? '';

    // Kiểm tra số nguyên hợp lệ
    $maLoaiHopLe = filter_var($maLoai, FILTER_VALIDATE_INT);
    $soLuongHopLe = filter_var($soLuong, FILTER_VALIDATE_INT);
    $mucTonHopLe = filter_var($mucTonToiThieu, FILTER_VALIDATE_INT);

    $duongDanAnhMoi = $hangHoa['hinhAnh'] ?? null;
    $tepAnhMoi = null;
    $thongBao = '';

    if (
        $tenHang === '' ||
        $maLoai === '' ||
        $donViTinh === '' ||
        $donGia === '' ||
        $soLuong === '' ||
        $mucTonToiThieu === ''
    ) {

        $thongBao = 'Vui lòng nhập đầy đủ thông tin!';

    } elseif (
        $maLoaiHopLe === false || $maLoaiHopLe <= 0 ||
        !is_numeric($donGia) || $donGia < 0 ||
        $soLuongHopLe === false || $soLuongHopLe < 0 ||
        $mucTonHopLe === false || $mucTonHopLe < 0
    ) {

        $thongBao = 'Vui lòng nhập dữ liệu hợp lệ!';

    } else {

        // Kiểm tra ảnh mới nếu người dùng chọn
        if (
            isset($_FILES['hinhAnh']) &&
            $_FILES['hinhAnh']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $tepAnh = $_FILES['hinhAnh'];

            if ($tepAnh['error'] !== UPLOAD_ERR_OK) {

                $thongBao = 'Có lỗi xảy ra khi tải ảnh lên!';

            } elseif ($tepAnh['size'] > 2 * 1024 * 1024) {

                $thongBao = 'Ảnh không được vượt quá 2MB!';

            } else {

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tepAnh['tmp_name']);
                finfo_close($finfo);

                $dinhDangAnh = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $thongTinAnh = @getimagesize($tepAnh['tmp_name']);

                if (
                    !$thongTinAnh ||
                    !isset($dinhDangAnh[$mime]) ||
                    !is_uploaded_file($tepAnh['tmp_name'])
                ) {

                    $thongBao = 'Chỉ được tải ảnh JPG, PNG hoặc WEBP!';

                } else {

                    $thuMuc = __DIR__ . '/../uploads/hanghoa/';

                    if (!is_dir($thuMuc) || !is_writable($thuMuc)) {

                        $thongBao = 'Thư mục lưu ảnh không tồn tại hoặc không có quyền ghi!';

                    } else {

                        $tenFile = bin2hex(random_bytes(16))
                                 . '.' . $dinhDangAnh[$mime];

                        $duongDanAnhMoi = 'uploads/hanghoa/' . $tenFile;
                        $tepAnhMoi = $thuMuc . $tenFile;

                        if (!move_uploaded_file(
                            $tepAnh['tmp_name'],
                            $tepAnhMoi
                        )) {

                            $thongBao = 'Không thể lưu ảnh lên máy chủ!';
                            $duongDanAnhMoi = $hangHoa['hinhAnh'] ?? null;
                            $tepAnhMoi = null;
                        }
                    }
                }
            }
        }

        // Cập nhật database
        if ($thongBao === '') {

            try {

                $sql = "UPDATE hanghoa SET
                            tenHang = :tenHang,
                            maLoai = :maLoai,
                            donViTinh = :donViTinh,
                            donGia = :donGia,
                            soLuong = :soLuong,
                            mucTonToiThieu = :mucTonToiThieu,
                            hinhAnh = :hinhAnh
                        WHERE maHang = :maHang";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    'tenHang' => $tenHang,
                    'maLoai' => $maLoaiHopLe,
                    'donViTinh' => $donViTinh,
                    'donGia' => $donGia,
                    'soLuong' => $soLuongHopLe,
                    'mucTonToiThieu' => $mucTonHopLe,
                    'hinhAnh' => $duongDanAnhMoi,
                    'maHang' => $maHang
                ]);

                // Xóa ảnh cũ sau khi cập nhật thành công
                if (
                    $tepAnhMoi &&
                    !empty($hangHoa['hinhAnh'])
                ) {
                    $anhCu = __DIR__ . '/../' . $hangHoa['hinhAnh'];

                    if (is_file($anhCu)) {
                        unlink($anhCu);
                    }
                }

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {

                // Xóa ảnh mới nếu cập nhật database thất bại
                if ($tepAnhMoi && is_file($tepAnhMoi)) {
                    unlink($tepAnhMoi);
                }

                $thongBao = 'Không thể cập nhật hàng hóa. Vui lòng thử lại!';
            }
        }
    }

    // Giữ lại dữ liệu nếu có lỗi
    $hangHoa['tenHang'] = $tenHang;
    $hangHoa['maLoai'] = $maLoai;
    $hangHoa['donViTinh'] = $donViTinh;
    $hangHoa['donGia'] = $donGia;
    $hangHoa['soLuong'] = $soLuong;
    $hangHoa['mucTonToiThieu'] = $mucTonToiThieu;
}

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Chỉnh sửa thông tin hàng hóa</h3>
</div>

<?php if ($thongBao !== ''): ?>
    <p class="thong-bao-loi">
        <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST"
      enctype="multipart/form-data"
      class="form-hang-hoa">

    <!-- CSRF Token -->
    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <label>Mã hàng</label>
    <input type="text"
           value="<?= htmlspecialchars($hangHoa['maHang'], ENT_QUOTES, 'UTF-8') ?>"
           disabled>

    <label>Tên hàng hóa</label>
    <input type="text"
           name="tenHang"
           value="<?= htmlspecialchars($hangHoa['tenHang'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Loại hàng</label>
    <select name="maLoai" required>

        <?php foreach ($danhSachLoai as $loai): ?>
            <option value="<?= htmlspecialchars($loai['maLoai'], ENT_QUOTES, 'UTF-8') ?>"
                <?= $hangHoa['maLoai'] == $loai['maLoai'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($loai['tenLoai'], ENT_QUOTES, 'UTF-8') ?>

            </option>
        <?php endforeach; ?>

    </select>

    <label>Đơn vị tính</label>
    <input type="text"
           name="donViTinh"
           value="<?= htmlspecialchars($hangHoa['donViTinh'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Đơn giá (VNĐ)</label>
    <input type="number"
           name="donGia"
           min="0"
           step="0.01"
           value="<?= htmlspecialchars($hangHoa['donGia'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Số lượng</label>
    <input type="number"
           name="soLuong"
           min="0"
           value="<?= htmlspecialchars($hangHoa['soLuong'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Mức tồn tối thiểu</label>
    <input type="number"
           name="mucTonToiThieu"
           min="0"
           value="<?= htmlspecialchars($hangHoa['mucTonToiThieu'], ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Hình ảnh sản phẩm</label>

    <?php if (!empty($hangHoa['hinhAnh'])): ?>
        <div style="margin-bottom: 12px;">
            <p>Ảnh hiện tại:</p>

            <img src="../<?= htmlspecialchars(ltrim($hangHoa['hinhAnh'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                 alt="Ảnh sản phẩm"
                 style="width:120px;height:120px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
        </div>
    <?php else: ?>
        <p style="color:#888;">Sản phẩm chưa có ảnh.</p>
    <?php endif; ?>

    <input type="file"
           name="hinhAnh"
           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

    <small>Chấp nhận JPG, PNG, WEBP. Dung lượng tối đa 2MB. Không chọn ảnh nếu muốn giữ ảnh hiện tại.</small>

    <button type="submit">Cập nhật hàng hóa</button>

    <a href="index.php" class="nut nut-sua">
        Quay lại
    </a>

</form>

<?php require_once '../includes/footer.php'; ?>
