
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được nhập dữ liệu hàng hóa
yeuCauVaiTro(['admin']);

$tieuDe = 'Nhập hàng hóa từ CSV';
$thongBao = '';
$danhSachLoi = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF
    kiemTraCsrfToken();

    if (
        !isset($_FILES['fileCSV']) ||
        $_FILES['fileCSV']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        $danhSachLoi[] = 'Vui lòng chọn file CSV!';
    } elseif ($_FILES['fileCSV']['error'] !== UPLOAD_ERR_OK) {
        $danhSachLoi[] = 'Có lỗi xảy ra khi tải file lên!';
    } elseif ($_FILES['fileCSV']['size'] > 5 * 1024 * 1024) {
        $danhSachLoi[] = 'File CSV không được vượt quá 5MB!';
    } else {

        $tepCSV = $_FILES['fileCSV']['tmp_name'];
        $tenFile = $_FILES['fileCSV']['name'];

        $duoiFile = strtolower(pathinfo($tenFile, PATHINFO_EXTENSION));

        if ($duoiFile !== 'csv' || !is_uploaded_file($tepCSV)) {

            $danhSachLoi[] = 'Vui lòng chọn file có định dạng CSV hợp lệ!';

        } else {

            $handle = fopen($tepCSV, 'r');

            if (!$handle) {

                $danhSachLoi[] = 'Không thể đọc file CSV!';

            } else {

                // Đọc dòng tiêu đề
                $tieuDeCSV = fgetcsv($handle, 0, ',', '"', '\\');

                if (!$tieuDeCSV) {

                    $danhSachLoi[] = 'File CSV không có dữ liệu!';

                } else {

                    // Loại bỏ BOM UTF-8 nếu có
                    $tieuDeCSV[0] = preg_replace(
                        '/^\xEF\xBB\xBF/',
                        '',
                        $tieuDeCSV[0]
                    );

                    // Mẫu CSV gồm 7 cột
                    $tieuDeChuan = [
                        'maHang',
                        'tenHang',
                        'maLoai',
                        'donViTinh',
                        'donGia',
                        'soLuong',
                        'mucTonToiThieu'
                    ];

                    $tieuDeCSV = array_map('trim', $tieuDeCSV);

                    if ($tieuDeCSV !== $tieuDeChuan) {

                        $danhSachLoi[] =
                            'Tiêu đề cột không đúng mẫu. '
                            . 'Vui lòng sử dụng file mau_hang_hoa.csv!';

                    } else {

                        $duLieuNhap = [];
                        $maHangTrongFile = [];
                        $tenHangTrongFile = [];
                        $soDong = 1;

                        // Chuẩn bị câu lệnh kiểm tra loại hàng
                        $stmtLoai = $conn->prepare("
                            SELECT COUNT(*)
                            FROM loaihang
                            WHERE maLoai = :maLoai
                        ");

                        // Chuẩn bị câu lệnh kiểm tra mã hàng trùng
                        $stmtMaHang = $conn->prepare("
                            SELECT COUNT(*)
                            FROM hanghoa
                            WHERE maHang = :maHang
                        ");

                        // Chuẩn bị câu lệnh kiểm tra tên hàng trùng
                        $stmtTrung = $conn->prepare("
                            SELECT COUNT(*)
                            FROM hanghoa
                            WHERE LOWER(tenHang) = LOWER(:tenHang)
                        ");

                        // Đọc từng dòng dữ liệu
                        while (($dong = fgetcsv(
                            $handle,
                            0,
                            ',',
                            '"',
                            '\\'
                        )) !== false) {

                            $soDong++;

                            // Bỏ qua dòng trống
                            if (
                                $dong === [null] ||
                                count(array_filter(
                                    $dong,
                                    fn($v) => trim((string)$v) !== ''
                                )) === 0
                            ) {
                                continue;
                            }

                            if (count($dong) !== 7) {
                                $danhSachLoi[] =
                                    "Dòng $soDong: Phải có đúng 7 cột dữ liệu!";
                                continue;
                            }

                            $dong = array_map(
                                fn($v) => trim((string)$v),
                                $dong
                            );

                            [
                                $maHang,
                                $tenHang,
                                $maLoai,
                                $donViTinh,
                                $donGia,
                                $soLuong,
                                $mucTonToiThieu
                            ] = $dong;

                            $loiDong = [];

                            // Kiểm tra UTF-8
                            foreach ($dong as $giaTri) {
                                if (preg_match('//u', $giaTri) !== 1) {
                                    $loiDong[] = 'Dữ liệu không đúng mã hóa UTF-8';
                                    break;
                                }
                            }

                            // Chuẩn hóa mã hàng thành chữ in hoa
                            $maHang = strtoupper($maHang);

                            // Kiểm tra mã hàng
                            if ($maHang === '') {
                                $loiDong[] = 'Mã hàng không được để trống';
                            } elseif (!preg_match('/^[A-Z0-9]{1,20}$/', $maHang)) {
                                $loiDong[] =
                                    'Mã hàng chỉ được chứa chữ cái và chữ số, tối đa 20 ký tự';
                            } else {

                                // Kiểm tra trùng mã trong file CSV
                                if (isset($maHangTrongFile[$maHang])) {
                                    $loiDong[] = 'Mã hàng bị trùng trong file CSV';
                                } else {
                                    $maHangTrongFile[$maHang] = true;
                                }

                                // Kiểm tra trùng mã trong CSDL
                                $stmtMaHang->execute([
                                    'maHang' => $maHang
                                ]);

                                if ($stmtMaHang->fetchColumn()) {
                                    $loiDong[] =
                                        'Mã hàng đã tồn tại trong hệ thống';
                                }
                            }

                            // Kiểm tra tên hàng
                            if ($tenHang === '') {
                                $loiDong[] = 'Tên hàng không được để trống';
                            } elseif (
                                (function_exists('mb_strlen')
                                    ? mb_strlen($tenHang, 'UTF-8')
                                    : strlen($tenHang)) > 150
                            ) {
                                $loiDong[] = 'Tên hàng không được vượt quá 150 ký tự';
                            }

                            // Kiểm tra mã loại
                            if (
                                filter_var($maLoai, FILTER_VALIDATE_INT) === false
                                || (int)$maLoai <= 0
                            ) {
                                $loiDong[] = 'Mã loại phải là số nguyên dương';
                            } else {
                                $stmtLoai->execute([
                                    'maLoai' => (int)$maLoai
                                ]);

                                if (!$stmtLoai->fetchColumn()) {
                                    $loiDong[] = 'Mã loại không tồn tại';
                                }
                            }

                            // Kiểm tra đơn vị tính
                            if ($donViTinh === '') {
                                $loiDong[] = 'Đơn vị tính không được để trống';
                            } elseif (
                                (function_exists('mb_strlen')
                                    ? mb_strlen($donViTinh, 'UTF-8')
                                    : strlen($donViTinh)) > 30
                            ) {
                                $loiDong[] = 'Đơn vị tính không được vượt quá 30 ký tự';
                            }

                            // Kiểm tra đơn giá
                            if (
                                $donGia === '' ||
                                !is_numeric($donGia) ||
                                !is_finite((float)$donGia) ||
                                (float)$donGia < 0 ||
                                (float)$donGia > 9999999999.99
                            ) {
                                $loiDong[] = 'Đơn giá không hợp lệ';
                            }

                            // Kiểm tra số lượng
                            if (
                                filter_var($soLuong, FILTER_VALIDATE_INT) === false
                                || (int)$soLuong < 0
                            ) {
                                $loiDong[] = 'Số lượng phải là số nguyên không âm';
                            }

                            // Kiểm tra mức tồn tối thiểu
                            if (
                                filter_var(
                                    $mucTonToiThieu,
                                    FILTER_VALIDATE_INT
                                ) === false
                                || (int)$mucTonToiThieu < 0
                            ) {
                                $loiDong[] =
                                    'Mức tồn tối thiểu phải là số nguyên không âm';
                            }

                            // Kiểm tra trùng tên trong file
                            $tenChuan = function_exists('mb_strtolower')
                                ? mb_strtolower($tenHang, 'UTF-8')
                                : strtolower($tenHang);

                            if ($tenHang !== '') {

                                if (isset($tenHangTrongFile[$tenChuan])) {
                                    $loiDong[] = 'Tên hàng bị trùng trong file CSV';
                                } else {
                                    $tenHangTrongFile[$tenChuan] = true;
                                }

                                // Kiểm tra trùng trong CSDL
                                $stmtTrung->execute([
                                    'tenHang' => $tenHang
                                ]);

                                if ($stmtTrung->fetchColumn()) {
                                    $loiDong[] =
                                        'Tên hàng đã tồn tại trong hệ thống';
                                }
                            }

                            if (count($loiDong) > 0) {

                                $danhSachLoi[] =
                                    "Dòng $soDong: "
                                    . implode('; ', $loiDong);

                            } else {

                                $duLieuNhap[] = [
                                    'maHang' => $maHang,
                                    'tenHang' => $tenHang,
                                    'maLoai' => (int)$maLoai,
                                    'donViTinh' => $donViTinh,
                                    'donGia' => (float)$donGia,
                                    'soLuong' => (int)$soLuong,
                                    'mucTonToiThieu' => (int)$mucTonToiThieu
                                ];
                            }
                        }

                        if (count($duLieuNhap) === 0 && count($danhSachLoi) === 0) {
                            $danhSachLoi[] =
                                'File CSV không có dòng dữ liệu hợp lệ!';
                        }

                        // Chỉ nhập khi toàn bộ dữ liệu hợp lệ
                        if (
                            count($danhSachLoi) === 0 &&
                            count($duLieuNhap) > 0
                        ) {

                            try {

                                $conn->beginTransaction();

                                $sql = "
                                    INSERT INTO hanghoa (
                                        maHang,
                                        tenHang,
                                        maLoai,
                                        donViTinh,
                                        donGia,
                                        soLuong,
                                        mucTonToiThieu,
                                        trangThai,
                                        hinhAnh
                                    )
                                    VALUES (
                                        :maHang,
                                        :tenHang,
                                        :maLoai,
                                        :donViTinh,
                                        :donGia,
                                        :soLuong,
                                        :mucTonToiThieu,
                                        1,
                                        NULL
                                    )
                                ";

                                $stmtInsert = $conn->prepare($sql);

                                foreach ($duLieuNhap as $item) {
                                    $stmtInsert->execute($item);
                                }

                                $conn->commit();

                                $thongBao =
                                    'Nhập thành công '
                                    . count($duLieuNhap)
                                    . ' mặt hàng!';

                            } catch (Exception $e) {

                                if ($conn->inTransaction()) {
                                    $conn->rollBack();
                                }

                                $danhSachLoi[] =
                                    'Không thể nhập dữ liệu. Vui lòng kiểm tra lại!';
                            }
                        }
                    }
                }

                fclose($handle);
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Nhập hàng hóa từ CSV</h3>
        <p>Thêm nhiều mặt hàng vào hệ thống bằng file CSV.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<?php if ($thongBao !== ''): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (count($danhSachLoi) > 0): ?>
    <div class="alert alert-danger">
        <strong>Không thể nhập dữ liệu vì có lỗi:</strong>

        <ul>
            <?php foreach ($danhSachLoi as $loi): ?>
                <li>
                    <?= htmlspecialchars($loi, ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Hướng dẫn nhập dữ liệu</h3>

    <p>1. Tải file CSV mẫu bên dưới.</p>
    <p>2. Điền thông tin hàng hóa theo đúng 7 cột trong file mẫu.</p>
    <p>3. Mã hàng do người dùng tự nhập, ví dụ: HH001, SP001.</p>
    <p>4. Lưu file với định dạng CSV UTF-8.</p>
    <p>5. Chọn file và nhấn nút Nhập dữ liệu.</p>

    <a href="mau_hang_hoa.csv"
       class="btn btn-secondary"
       download>
        <i class="fa-solid fa-download"></i>
        Tải file CSV mẫu
    </a>
</div>

<div class="card">
    <h3>Chọn file CSV</h3>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                taoCsrfToken(),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <div class="form-group">
            <label for="fileCSV">File dữ liệu CSV</label>

            <input
                type="file"
                name="fileCSV"
                id="fileCSV"
                accept=".csv"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-file-import"></i>
            Nhập dữ liệu
        </button>

    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
