
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Lập phiếu xuất';

$loi = '';

$nguoiNhan = '';
$ghiChu = '';

$dsHangHoa = [];

$stmtHang = $conn->prepare("
    SELECT maHang, tenHang, donViTinh, donGia, soLuong
    FROM hanghoa
    WHERE trangThai = 1
    ORDER BY tenHang ASC
");
$stmtHang->execute();
$dsHangHoa = $stmtHang->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra CSRF Token
    kiemTraCsrfToken();

    // Kiểm tra dữ liệu người nhận
    $nguoiNhanRaw = $_POST['nguoiNhan'] ?? '';
    $ghiChuRaw = $_POST['ghiChu'] ?? '';

    $nguoiNhan = is_string($nguoiNhanRaw)
        ? trim($nguoiNhanRaw)
        : '';

    $ghiChu = is_string($ghiChuRaw)
        ? trim($ghiChuRaw)
        : '';

    $maHangList = $_POST['maHang'] ?? [];
    $soLuongList = $_POST['soLuong'] ?? [];

    if ($nguoiNhan === '') {
        $loi = 'Vui lòng nhập tên người nhận hàng.';
    } elseif (mb_strlen($nguoiNhan, 'UTF-8') > 100) {
        $loi = 'Tên người nhận không được vượt quá 100 ký tự.';
    } elseif (
        !is_array($maHangList) ||
        !is_array($soLuongList) ||
        count($maHangList) === 0 ||
        count($maHangList) !== count($soLuongList)
    ) {
        $loi = 'Vui lòng chọn ít nhất một mặt hàng.';
    } else {

        $matHang = [];
        $daChon = [];

        foreach ($maHangList as $i => $maHangNhap) {

            // Kiểm tra dữ liệu đơn, không nhận mảng lồng nhau
            if (
                !is_scalar($maHangNhap) ||
                !is_scalar($soLuongList[$i] ?? null)
            ) {
                $loi = 'Dữ liệu mặt hàng không hợp lệ.';
                break;
            }

            // Giữ mã hàng dưới dạng chuỗi
            $maHang = strtoupper(trim((string)$maHangNhap));
            $soLuongRaw = trim((string)$soLuongList[$i]);

            // Kiểm tra mã hàng
            if (
                $maHang === '' ||
                !preg_match('/^[A-Z0-9]{1,20}$/', $maHang)
            ) {
                $loi = 'Vui lòng chọn mặt hàng hợp lệ.';
                break;
            }

            // Kiểm tra số lượng là số nguyên dương
            if (!preg_match('/^[0-9]+$/', $soLuongRaw)) {
                $loi = 'Số lượng xuất phải là số nguyên lớn hơn 0.';
                break;
            }

            // Chuẩn hóa số lượng trước khi kiểm tra giới hạn kiểu int
            $soLuongChuanHoa = ltrim($soLuongRaw, '0');

            if ($soLuongChuanHoa === '') {
                $soLuongChuanHoa = '0';
            }

            $soLuong = filter_var(
                $soLuongChuanHoa,
                FILTER_VALIDATE_INT
            );

            if ($soLuong === false || $soLuong <= 0) {
                $loi = 'Số lượng xuất không hợp lệ.';
                break;
            }

            // Kiểm tra trùng mặt hàng
            if (isset($daChon[$maHang])) {
                $loi = 'Không được chọn trùng một mặt hàng trong cùng phiếu xuất.';
                break;
            }

            $daChon[$maHang] = true;

            $matHang[] = [
                'maHang' => $maHang,
                'soLuong' => $soLuong
            ];
        }

        if ($loi === '') {

            try {

                $conn->beginTransaction();

                // Kiểm tra tồn kho và khóa các dòng hàng hóa
                $stmtKiemTra = $conn->prepare("
                    SELECT maHang, tenHang, donGia, soLuong
                    FROM hanghoa
                    WHERE maHang = :maHang
                      AND trangThai = 1
                    FOR UPDATE
                ");

                // Thêm chi tiết phiếu xuất
                $stmtChiTiet = $conn->prepare("
                    INSERT INTO chitietphieuxuat
                    (maPX, maHang, soLuongXuat, donGiaXuat)
                    VALUES
                    (:maPX, :maHang, :soLuongXuat, :donGiaXuat)
                ");

                // Cập nhật tồn kho
                $stmtCapNhat = $conn->prepare("
                    UPDATE hanghoa
                    SET soLuong = soLuong - :soLuongXuat
                    WHERE maHang = :maHang
                      AND trangThai = 1
                      AND soLuong >= :soLuongKiemTra
                ");

                // Kiểm tra tất cả mặt hàng trước khi lưu phiếu
                $thongTinHang = [];

                foreach ($matHang as $item) {

                    $stmtKiemTra->execute([
                        'maHang' => $item['maHang']
                    ]);

                    $hang = $stmtKiemTra->fetch(PDO::FETCH_ASSOC);

                    if (!$hang) {
                        throw new Exception(
                            'Không tìm thấy một mặt hàng đã chọn hoặc mặt hàng đã ngừng kinh doanh.'
                        );
                    }

                    if ($item['soLuong'] > (int)$hang['soLuong']) {
                        throw new Exception(
                            'Mặt hàng "' . $hang['tenHang'] .
                            '" chỉ còn ' . $hang['soLuong'] .
                            ' sản phẩm trong kho.'
                        );
                    }

                    $thongTinHang[] = [
                        'maHang' => $hang['maHang'],
                        'soLuong' => $item['soLuong'],
                        'donGia' => $hang['donGia']
                    ];
                }

                // Tạo phiếu xuất
                $stmtPhieu = $conn->prepare("
                    INSERT INTO phieuxuat
                    (maTK, nguoiNhan, ghiChu)
                    VALUES
                    (:maTK, :nguoiNhan, :ghiChu)
                ");

                $stmtPhieu->execute([
                    'maTK' => $_SESSION['user_id'],
                    'nguoiNhan' => $nguoiNhan,
                    'ghiChu' => $ghiChu !== '' ? $ghiChu : null
                ]);

                $maPX = $conn->lastInsertId();

                // Lưu chi tiết và trừ số lượng tồn kho
                foreach ($thongTinHang as $item) {

                    $stmtChiTiet->execute([
                        'maPX' => $maPX,
                        'maHang' => $item['maHang'],
                        'soLuongXuat' => $item['soLuong'],
                        'donGiaXuat' => $item['donGia']
                    ]);

                    $stmtCapNhat->execute([
                        'soLuongXuat' => $item['soLuong'],
                        'maHang' => $item['maHang'],
                        'soLuongKiemTra' => $item['soLuong']
                    ]);

                    if ($stmtCapNhat->rowCount() !== 1) {
                        throw new Exception(
                            'Không thể cập nhật số lượng tồn kho.'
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
                    'Lỗi lập phiếu xuất: ' . $e->getMessage()
                );

                // Hiển thị thông báo phù hợp
                if ($e instanceof Exception && !$e instanceof PDOException) {
                    $loi = $e->getMessage();
                } else {
                    $loi = 'Không thể lập phiếu xuất. Vui lòng kiểm tra lại dữ liệu và thử lại.';
                }
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Lập phiếu xuất kho</h3>
        <p>Nhập thông tin người nhận và các mặt hàng cần xuất.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<?php if ($loi !== ''): ?>
    <div class="alert-danger">
        <?= htmlspecialchars($loi, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST">

    <!-- CSRF Token -->
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="card">
        <h3>Thông tin phiếu xuất</h3>

        <div class="form-group">
            <label for="nguoiNhan">Người nhận hàng <span style="color:red">*</span></label>

            <input
                type="text"
                id="nguoiNhan"
                name="nguoiNhan"
                maxlength="100"
                required
                value="<?= htmlspecialchars($nguoiNhan, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Nhập tên người hoặc bộ phận nhận hàng"
            >
        </div>

        <div class="form-group">
            <label for="ghiChu">Ghi chú</label>

            <textarea
                id="ghiChu"
                name="ghiChu"
                rows="3"
                placeholder="Nhập ghi chú nếu có..."
            ><?= htmlspecialchars($ghiChu, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
    </div>

    <div class="card">
        <h3>Danh sách mặt hàng xuất</h3>

        <?php if (count($dsHangHoa) === 0): ?>

            <p>Chưa có hàng hóa trong kho.</p>

        <?php else: ?>

            <div class="table-responsive">
                <table id="bangMatHang">
                    <thead>
                        <tr>
                            <th>Hàng hóa</th>
                            <th>Tồn kho</th>
                            <th>Số lượng xuất</th>
                            <th>Đơn giá</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="danhSachDong">
                        <tr>
                            <td>
                                <select name="maHang[]" required onchange="capNhatThongTin(this)">
                                    <option value="">-- Chọn hàng hóa --</option>

                                    <?php foreach ($dsHangHoa as $hang): ?>
                                        <option
                                            value="<?= htmlspecialchars($hang['maHang'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-ton="<?= (int)$hang['soLuong'] ?>"
                                            data-gia="<?= (float)$hang['donGia'] ?>"
                                        >
                                            <?= htmlspecialchars($hang['tenHang'], ENT_QUOTES, 'UTF-8') ?>
                                            (<?= htmlspecialchars($hang['maHang'], ENT_QUOTES, 'UTF-8') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                            <td class="ton-kho">-</td>

                            <td>
                                <input
                                    type="number"
                                    name="soLuong[]"
                                    min="1"
                                    step="1"
                                    required
                                    placeholder="Số lượng"
                                >
                            </td>

                            <td class="don-gia">-</td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-danger"
                                    onclick="xoaDong(this)"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button
                type="button"
                class="btn btn-secondary"
                onclick="themDong()"
                style="margin-top: 15px;"
            >
                <i class="fa-solid fa-plus"></i>
                Thêm mặt hàng
            </button>

        <?php endif; ?>
    </div>

    <?php if (count($dsHangHoa) > 0): ?>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            Lưu phiếu xuất
        </button>
    <?php endif; ?>

</form>

<script>
const danhSachHang = <?= json_encode(
    $dsHangHoa,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
) ?>;

function escapeHTML(text) {
    return String(text).replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

function taoLuaChonHang() {
    let html = '<option value="">-- Chọn hàng hóa --</option>';

    danhSachHang.forEach(function(hang) {
        html += `
            <option
                value="${escapeHTML(hang.maHang)}"
                data-ton="${Number(hang.soLuong)}"
                data-gia="${Number(hang.donGia)}"
            >
                ${escapeHTML(hang.tenHang)}
                (${escapeHTML(hang.maHang)})
            </option>
        `;
    });

    return html;
}

function themDong() {
    const tbody = document.getElementById('danhSachDong');
    const tr = document.createElement('tr');

    tr.innerHTML = `
        <td>
            <select name="maHang[]" required onchange="capNhatThongTin(this)">
                ${taoLuaChonHang()}
            </select>
        </td>

        <td class="ton-kho">-</td>

        <td>
            <input
                type="number"
                name="soLuong[]"
                min="1"
                step="1"
                required
                placeholder="Số lượng"
            >
        </td>

        <td class="don-gia">-</td>

        <td>
            <button type="button" class="btn btn-danger" onclick="xoaDong(this)">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(tr);
}

function capNhatThongTin(select) {
    const row = select.closest('tr');
    const option = select.options[select.selectedIndex];

    if (!option.value) {
        row.querySelector('.ton-kho').textContent = '-';
        row.querySelector('.don-gia').textContent = '-';
        row.querySelector('input[name="soLuong[]"]').removeAttribute('max');
        return;
    }

    const tonKho = Number(option.dataset.ton);
    const donGia = Number(option.dataset.gia);

    row.querySelector('.ton-kho').textContent =
        tonKho.toLocaleString('vi-VN');

    row.querySelector('.don-gia').textContent =
        donGia.toLocaleString('vi-VN') + ' đ';

    const inputSoLuong = row.querySelector('input[name="soLuong[]"]');
    inputSoLuong.max = tonKho;
}

function xoaDong(button) {
    const tbody = document.getElementById('danhSachDong');

    if (tbody.rows.length <= 1) {
        alert('Phiếu xuất phải có ít nhất một mặt hàng.');
        return;
    }

    button.closest('tr').remove();
}

document.addEventListener('change', function(event) {
    if (event.target.matches('select[name="maHang[]"]')) {
        capNhatThongTin(event.target);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
