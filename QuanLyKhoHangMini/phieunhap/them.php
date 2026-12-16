
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Tạo phiếu nhập';
$thongBaoLoi = '';

// Lấy danh sách nhà cung cấp
$stmt = $conn->query("
    SELECT mancc, tenncc
    FROM nhacungcap
    ORDER BY tenncc ASC
");
$dsNhaCungCap = $stmt->fetchAll();

// Lấy danh sách hàng hóa đang hoạt động
$stmt = $conn->query("
    SELECT mahang, tenhang, donvitinh
    FROM hanghoa
    WHERE trangthai = 1
    ORDER BY tenhang ASC
");
$dsHangHoa = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    // Kiểm tra và chuẩn hóa mã nhà cung cấp
    $maNCCRaw = $_POST['maNCC'] ?? '';
    $maNCC = 0;

    if (
        is_scalar($maNCCRaw) &&
        preg_match('/^[1-9][0-9]*$/', (string)$maNCCRaw)
    ) {
        $maNCCHopLe = filter_var(
            $maNCCRaw,
            FILTER_VALIDATE_INT
        );

        if ($maNCCHopLe !== false) {
            $maNCC = $maNCCHopLe;
        }
    }

    $ghiChuRaw = $_POST['ghiChu'] ?? '';
    $ghiChu = is_string($ghiChuRaw)
        ? trim($ghiChuRaw)
        : '';

    $maHang = $_POST['maHang'] ?? [];
    $soLuong = $_POST['soLuong'] ?? [];
    $donGia = $_POST['donGia'] ?? [];

    $chiTiet = [];
    $daChon = [];

    // Kiểm tra nhà cung cấp
    if ($maNCC <= 0) {
        $thongBaoLoi = 'Vui lòng chọn nhà cung cấp hợp lệ!';
    } else {
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM nhacungcap
            WHERE mancc = :mancc
        ");

        $stmt->execute([
            'mancc' => $maNCC
        ]);

        if (!$stmt->fetchColumn()) {
            $thongBaoLoi = 'Nhà cung cấp không tồn tại!';
        }
    }

    // Kiểm tra danh sách mặt hàng
    if ($thongBaoLoi === '') {

        if (
            !is_array($maHang) ||
            !is_array($soLuong) ||
            !is_array($donGia) ||
            count($maHang) !== count($soLuong) ||
            count($maHang) !== count($donGia)
        ) {
            $thongBaoLoi = 'Dữ liệu mặt hàng không hợp lệ!';
        } else {

            for ($i = 0; $i < count($maHang); $i++) {

                // Chỉ chấp nhận dữ liệu đơn
                if (
                    !is_scalar($maHang[$i] ?? null) ||
                    !is_scalar($soLuong[$i] ?? null) ||
                    !is_scalar($donGia[$i] ?? null)
                ) {
                    $thongBaoLoi = 'Dữ liệu mặt hàng không hợp lệ!';
                    break;
                }

                $idHang = trim((string)$maHang[$i]);
                $slNhap = trim((string)$soLuong[$i]);
                $gia = trim((string)$donGia[$i]);

                // Bỏ qua dòng chưa nhập dữ liệu
                if (
                    $idHang === '' &&
                    $slNhap === '' &&
                    $gia === ''
                ) {
                    continue;
                }

                // Kiểm tra mã hàng
                if (
                    $idHang === '' ||
                    !preg_match('/^[A-Z0-9]{1,20}$/i', $idHang)
                ) {
                    $thongBaoLoi = 'Mã hàng hóa không hợp lệ!';
                    break;
                }

                // Kiểm tra số lượng
                if (
                    $slNhap === '' ||
                    !preg_match('/^[0-9]+$/', $slNhap)
                ) {
                    $thongBaoLoi = 'Số lượng nhập phải là số nguyên dương!';
                    break;
                }

                // Chuẩn hóa số lượng để kiểm tra giới hạn kiểu int
                $slNhapChuanHoa = ltrim($slNhap, '0');

                if ($slNhapChuanHoa === '') {
                    $slNhapChuanHoa = '0';
                }

                $slNhapHopLe = filter_var(
                    $slNhapChuanHoa,
                    FILTER_VALIDATE_INT
                );

                if (
                    $slNhapHopLe === false ||
                    $slNhapHopLe <= 0
                ) {
                    $thongBaoLoi = 'Số lượng nhập không hợp lệ!';
                    break;
                }

                // Kiểm tra đơn giá: chỉ nhận số không âm,
                // tối đa 2 chữ số sau dấu thập phân
                if (
                    $gia === '' ||
                    !preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/', $gia) ||
                    !is_finite((float)$gia)
                ) {
                    $thongBaoLoi = 'Đơn giá nhập không hợp lệ!';
                    break;
                }

                // Chuẩn hóa mã hàng
                $idHang = strtoupper($idHang);

                // Kiểm tra trùng mặt hàng
                if (isset($daChon[$idHang])) {
                    $thongBaoLoi =
                        'Không chọn trùng một mặt hàng trong cùng phiếu nhập!';
                    break;
                }

                $daChon[$idHang] = true;

                $chiTiet[] = [
                    'mahang' => $idHang,
                    'soluong' => $slNhapHopLe,
                    'dongia' => (float)$gia
                ];
            }
        }

        // Phiếu nhập phải có ít nhất một mặt hàng
        if (
            count($chiTiet) === 0 &&
            $thongBaoLoi === ''
        ) {
            $thongBaoLoi = 'Phiếu nhập phải có ít nhất một mặt hàng!';
        }
    }

    // Lưu phiếu nhập
    if ($thongBaoLoi === '') {

        try {
            $conn->beginTransaction();

            // Thêm phiếu nhập
            $sql = "
                INSERT INTO phieunhap (mancc, matk, ghichu)
                VALUES (:mancc, :matk, :ghichu)
            ";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'mancc' => $maNCC,
                'matk' => $_SESSION['user_id'],
                'ghichu' => $ghiChu !== '' ? $ghiChu : null
            ]);

            $maPN = $conn->lastInsertId();

            // Chuẩn bị câu lệnh thêm chi tiết
            $sqlChiTiet = "
                INSERT INTO chitietphieunhap
                    (mapn, mahang, soluongnhap, dongianhap)
                VALUES
                    (:mapn, :mahang, :soluong, :dongia)
            ";

            $stmtChiTiet = $conn->prepare($sqlChiTiet);

            // Chuẩn bị câu lệnh cập nhật tồn kho
            $sqlCapNhat = "
                UPDATE hanghoa
                SET soluong = soluong + :soluong
                WHERE mahang = :mahang
                  AND trangthai = 1
            ";

            $stmtCapNhat = $conn->prepare($sqlCapNhat);

            // Khóa và kiểm tra hàng hóa trước khi cập nhật
            $stmtKiemTra = $conn->prepare("
                SELECT mahang
                FROM hanghoa
                WHERE mahang = :mahang
                  AND trangthai = 1
                FOR UPDATE
            ");

            foreach ($chiTiet as $item) {

                // Kiểm tra mặt hàng còn hoạt động
                $stmtKiemTra->execute([
                    'mahang' => $item['mahang']
                ]);

                if (!$stmtKiemTra->fetch()) {
                    throw new Exception(
                        'Có mặt hàng không tồn tại hoặc đã ngừng kinh doanh!'
                    );
                }

                // Thêm chi tiết phiếu nhập
                $stmtChiTiet->execute([
                    'mapn' => $maPN,
                    'mahang' => $item['mahang'],
                    'soluong' => $item['soluong'],
                    'dongia' => $item['dongia']
                ]);

                // Cộng số lượng tồn kho
                $stmtCapNhat->execute([
                    'soluong' => $item['soluong'],
                    'mahang' => $item['mahang']
                ]);

                if ($stmtCapNhat->rowCount() !== 1) {
                    throw new Exception(
                        'Không thể cập nhật tồn kho!'
                    );
                }
            }

            // Hoàn tất giao dịch
            $conn->commit();

            header('Location: index.php');
            exit;

        } catch (Throwable $e) {

            // Hoàn tác nếu có lỗi
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            // Ghi lỗi kỹ thuật vào log
            error_log(
                'Lỗi tạo phiếu nhập: ' . $e->getMessage()
            );

            // Không hiển thị thông tin kỹ thuật ra giao diện
            $thongBaoLoi =
                'Không thể tạo phiếu nhập. Vui lòng kiểm tra lại dữ liệu và thử lại!';
        }
    }
}

include '../includes/header.php';

// Chuẩn bị dữ liệu POST để hiển thị lại form khi có lỗi
$maHangPost = is_array($_POST['maHang'] ?? null)
    ? $_POST['maHang']
    : [];

$soLuongPost = is_array($_POST['soLuong'] ?? null)
    ? $_POST['soLuong']
    : [];

$donGiaPost = is_array($_POST['donGia'] ?? null)
    ? $_POST['donGia']
    : [];

$soDong = max(1, count($maHangPost));
?>

<div class="tieu-de-trang">
    <div>
        <h3>Tạo phiếu nhập mới</h3>
        <p>Nhập thông tin nhà cung cấp và các mặt hàng cần nhập kho.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<?php if ($thongBaoLoi !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($thongBaoLoi, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" id="formPhieuNhap">

    <!-- CSRF Token -->
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="card">
        <h3>Thông tin phiếu nhập</h3>

        <div class="form-group">
            <label>Nhà cung cấp <span style="color:red;">*</span></label>

            <select name="maNCC" required>
                <option value="">-- Chọn nhà cung cấp --</option>

                <?php foreach ($dsNhaCungCap as $ncc): ?>
                    <option
                        value="<?= (int)$ncc['mancc'] ?>"
                        <?= (
                            (string)($_POST['maNCC'] ?? '') ===
                            (string)$ncc['mancc']
                        ) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($ncc['tenncc'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ghi chú</label>

            <textarea
                name="ghiChu"
                rows="3"
                placeholder="Nhập ghi chú nếu có..."
            ><?= htmlspecialchars(
                is_string($_POST['ghiChu'] ?? null)
                    ? $_POST['ghiChu']
                    : '',
                ENT_QUOTES,
                'UTF-8'
            ) ?></textarea>
        </div>
    </div>

    <div class="card">
        <div class="tieu-de-trang">
            <h3>Danh sách mặt hàng nhập</h3>

            <button type="button" class="btn btn-primary" id="btnThemDong">
                <i class="fa-solid fa-plus"></i>
                Thêm mặt hàng
            </button>
        </div>

        <div class="table-responsive">
            <table class="table" id="bangMatHang">
                <thead>
                    <tr>
                        <th>Mặt hàng</th>
                        <th>Số lượng nhập</th>
                        <th>Đơn giá nhập</th>
                        <th>Thành tiền</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="danhSachDong">

                    <?php for ($i = 0; $i < $soDong; $i++): ?>
                        <?php
                        $maHangHienTai = is_scalar($maHangPost[$i] ?? null)
                            ? (string)$maHangPost[$i]
                            : '';

                        $soLuongHienTai = is_scalar($soLuongPost[$i] ?? null)
                            ? (string)$soLuongPost[$i]
                            : '';

                        $donGiaHienTai = is_scalar($donGiaPost[$i] ?? null)
                            ? (string)$donGiaPost[$i]
                            : '';
                        ?>

                        <tr>
                            <td>
                                <select name="maHang[]" class="chon-hang">
                                    <option value="">-- Chọn mặt hàng --</option>

                                    <?php foreach ($dsHangHoa as $hang): ?>
                                        <option
                                            value="<?= htmlspecialchars($hang['mahang'], ENT_QUOTES, 'UTF-8') ?>"
                                            <?= $maHangHienTai === (string)$hang['mahang']
                                                ? 'selected'
                                                : '' ?>
                                        >
                                            <?= htmlspecialchars($hang['tenhang'], ENT_QUOTES, 'UTF-8') ?>
                                            (<?= htmlspecialchars($hang['donvitinh'], ENT_QUOTES, 'UTF-8') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="soLuong[]"
                                    class="so-luong"
                                    min="1"
                                    step="1"
                                    value="<?= htmlspecialchars($soLuongHienTai, ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Số lượng"
                                >
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="donGia[]"
                                    class="don-gia"
                                    min="0"
                                    step="0.01"
                                    value="<?= htmlspecialchars($donGiaHienTai, ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Đơn giá"
                                >
                            </td>

                            <td class="thanh-tien">0 đ</td>

                            <td>
                                <button type="button" class="btn btn-danger btnXoaDong">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endfor; ?>

                </tbody>
            </table>
        </div>

        <div style="text-align:right; margin-top:20px;">
            <h3>
                Tổng tiền:
                <span id="tongTien">0 đ</span>
            </h3>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
        <a href="index.php" class="btn btn-secondary">Hủy</a>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            Lưu phiếu nhập
        </button>
    </div>

</form>

<script>
const danhSachDong = document.getElementById('danhSachDong');
const tongTien = document.getElementById('tongTien');

const htmlLuaChon = `
    <option value="">-- Chọn mặt hàng --</option>
    <?php foreach ($dsHangHoa as $hang): ?>
        <option value="<?= htmlspecialchars($hang['mahang'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($hang['tenhang'], ENT_QUOTES, 'UTF-8') ?>
            (<?= htmlspecialchars($hang['donvitinh'], ENT_QUOTES, 'UTF-8') ?>)
        </option>
    <?php endforeach; ?>
`;

function dinhDangTien(soTien) {
    return new Intl.NumberFormat('vi-VN').format(soTien) + ' đ';
}

function tinhTongTien() {
    let tong = 0;

    danhSachDong.querySelectorAll('tr').forEach(dong => {
        const soLuong = Number(
            dong.querySelector('.so-luong').value
        ) || 0;

        const donGia = Number(
            dong.querySelector('.don-gia').value
        ) || 0;

        const thanhTien = soLuong * donGia;
        tong += thanhTien;

        dong.querySelector('.thanh-tien').textContent =
            dinhDangTien(thanhTien);
    });

    tongTien.textContent = dinhDangTien(tong);
}

function themDong() {
    const dong = document.createElement('tr');

    dong.innerHTML = `
        <td>
            <select name="maHang[]" class="chon-hang">
                ${htmlLuaChon}
            </select>
        </td>

        <td>
            <input
                type="number"
                name="soLuong[]"
                class="so-luong"
                min="1"
                step="1"
                placeholder="Số lượng"
            >
        </td>

        <td>
            <input
                type="number"
                name="donGia[]"
                class="don-gia"
                min="0"
                step="0.01"
                placeholder="Đơn giá"
            >
        </td>

        <td class="thanh-tien">0 đ</td>

        <td>
            <button type="button" class="btn btn-danger btnXoaDong">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    `;

    danhSachDong.appendChild(dong);
}

document.getElementById('btnThemDong').addEventListener('click', themDong);

danhSachDong.addEventListener('input', tinhTongTien);

danhSachDong.addEventListener('change', tinhTongTien);

danhSachDong.addEventListener('click', function(e) {
    const nutXoa = e.target.closest('.btnXoaDong');

    if (nutXoa) {
        const cacDong = danhSachDong.querySelectorAll('tr');

        if (cacDong.length > 1) {
            nutXoa.closest('tr').remove();
            tinhTongTien();
        } else {
            alert('Phiếu nhập phải có ít nhất một dòng mặt hàng!');
        }
    }
});

tinhTongTien();
</script>

<?php
include '../includes/footer.php';
?>
