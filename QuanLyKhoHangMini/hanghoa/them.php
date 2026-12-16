
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được thêm hàng hóa
yeuCauVaiTro(['admin']);

$tieuDe = 'Thêm hàng hóa';
$thongBao = '';

$sqlLoai = "SELECT * FROM loaihang ORDER BY maLoai";
$danhSachLoai = $conn->query($sqlLoai)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    $maHang = strtoupper(trim($_POST['maHang'] ?? ''));
    $tenHang = trim($_POST['tenHang'] ?? '');
    $maLoai = $_POST['maLoai'] ?? '';
    $donViTinh = trim($_POST['donViTinh'] ?? '');
    $donGia = $_POST['donGia'] ?? '';
    $soLuong = $_POST['soLuong'] ?? '';
    $mucTonToiThieu = $_POST['mucTonToiThieu'] ?? '';

    // Kiểm tra số lượng và mức tồn tối thiểu
    $soLuongHopLe = filter_var($soLuong, FILTER_VALIDATE_INT);
    $mucTonHopLe = filter_var($mucTonToiThieu, FILTER_VALIDATE_INT);

    $duongDanAnh = null;
    $tepDaLuu = null;

    if (
        $maHang === '' ||
        $tenHang === '' ||
        $maLoai === '' ||
        $donViTinh === '' ||
        $donGia === '' ||
        $soLuong === '' ||
        $mucTonToiThieu === ''
    ) {

        $thongBao = 'Vui lòng nhập đầy đủ thông tin!';

    } elseif (
        !preg_match('/^[A-Z0-9]{1,20}$/', $maHang)
    ) {

        $thongBao = 'Mã hàng chỉ được chứa chữ cái và chữ số, tối đa 20 ký tự!';

    } elseif (
        !is_numeric($donGia) || $donGia < 0 ||
        $soLuongHopLe === false || $soLuongHopLe < 0 ||
        $mucTonHopLe === false || $mucTonHopLe < 0
    ) {

        $thongBao = 'Đơn giá và số lượng phải là giá trị hợp lệ!';

    } else {

        // Kiểm tra mã hàng đã tồn tại
        $sqlKiemTra = "SELECT maHang FROM hanghoa WHERE maHang = :maHang";
        $stmtKiemTra = $conn->prepare($sqlKiemTra);
        $stmtKiemTra->execute(['maHang' => $maHang]);

        if ($stmtKiemTra->fetch()) {

            $thongBao = 'Mã hàng hóa đã tồn tại! Vui lòng nhập mã khác.';

        } else {

            // Xử lý upload ảnh nếu người dùng chọn ảnh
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

                    // Kiểm tra định dạng ảnh thực tế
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

                        // Xác định đường dẫn thư mục lưu ảnh
                        $thuMuc = __DIR__ . '/../uploads/hanghoa/';

                        if (!is_dir($thuMuc) || !is_writable($thuMuc)) {

                            $thongBao = 'Thư mục lưu ảnh không tồn tại hoặc không có quyền ghi!';

                        } else {

                            // Tạo tên ảnh ngẫu nhiên để tránh trùng lặp
                            $tenFile = bin2hex(random_bytes(16))
                                     . '.' . $dinhDangAnh[$mime];

                            // Đường dẫn lưu trong database
                            $duongDanAnh = 'uploads/hanghoa/' . $tenFile;

                            // Đường dẫn vật lý trên máy chủ
                            $tepDaLuu = $thuMuc . $tenFile;

                            if (!move_uploaded_file(
                                $tepAnh['tmp_name'],
                                $tepDaLuu
                            )) {

                                $thongBao = 'Không thể lưu ảnh lên máy chủ!';
                                $duongDanAnh = null;
                                $tepDaLuu = null;
                            }
                        }
                    }
                }
            }

            // Lưu hàng hóa vào database
            if ($thongBao === '') {

                try {

                    $sql = "INSERT INTO hanghoa
                            (maHang, tenHang, maLoai, donViTinh, donGia,
                             soLuong, mucTonToiThieu, trangThai, hinhAnh)
                            VALUES
                            (:maHang, :tenHang, :maLoai, :donViTinh, :donGia,
                             :soLuong, :mucTonToiThieu, 1, :hinhAnh)";

                    $stmt = $conn->prepare($sql);

                    $stmt->execute([
                        'maHang' => $maHang,
                        'tenHang' => $tenHang,
                        'maLoai' => $maLoai,
                        'donViTinh' => $donViTinh,
                        'donGia' => $donGia,
                        'soLuong' => $soLuongHopLe,
                        'mucTonToiThieu' => $mucTonHopLe,
                        'hinhAnh' => $duongDanAnh
                    ]);

                    header('Location: index.php');
                    exit;

                } catch (PDOException $e) {

                    // Xóa ảnh nếu lưu hàng hóa thất bại
                    if ($tepDaLuu && file_exists($tepDaLuu)) {
                        unlink($tepDaLuu);
                    }

                    $thongBao = 'Không thể thêm hàng hóa. Vui lòng thử lại!';
                }
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Thêm hàng hóa mới</h3>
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

    <label>Mã hàng hóa</label>
    <input type="text"
           name="maHang"
           value="<?= htmlspecialchars($_POST['maHang'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           placeholder="Ví dụ: HH001, SP001"
           maxlength="20"
           pattern="[A-Za-z0-9]+"
           title="Mã hàng chỉ được chứa chữ cái và chữ số"
           required>

    <label>Tên hàng hóa</label>
    <input type="text"
           name="tenHang"
           value="<?= htmlspecialchars($_POST['tenHang'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           placeholder="Nhập tên hàng hóa"
           required>

    <label>Loại hàng</label>
    <select name="maLoai" required>
        <option value="">-- Chọn loại hàng --</option>

        <?php foreach ($danhSachLoai as $loai): ?>
            <option value="<?= htmlspecialchars($loai['maLoai'], ENT_QUOTES, 'UTF-8') ?>"
                <?= ($_POST['maLoai'] ?? '') == $loai['maLoai'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($loai['tenLoai'], ENT_QUOTES, 'UTF-8') ?>

            </option>
        <?php endforeach; ?>
    </select>

    <label>Đơn vị tính</label>
    <input type="text"
           name="donViTinh"
           value="<?= htmlspecialchars($_POST['donViTinh'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           placeholder="Ví dụ: Chiếc, Kg, Hộp..."
           required>

    <label>Đơn giá (VNĐ)</label>
    <input type="number"
           name="donGia"
           min="0"
           step="0.01"
           value="<?= htmlspecialchars($_POST['donGia'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Số lượng</label>
    <input type="number"
           name="soLuong"
           min="0"
           value="<?= htmlspecialchars($_POST['soLuong'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Mức tồn tối thiểu</label>
    <input type="number"
           name="mucTonToiThieu"
           min="0"
           value="<?= htmlspecialchars($_POST['mucTonToiThieu'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           required>

    <label>Hình ảnh sản phẩm</label>
    <input type="file"
           name="hinhAnh"
           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

    <small>Chấp nhận JPG, PNG, WEBP. Dung lượng tối đa 2MB.</small>

    <button type="submit">Lưu hàng hóa</button>

    <a href="index.php" class="nut nut-sua">
        Quay lại
    </a>

</form>

<?php require_once '../includes/footer.php'; ?>
