
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Chi tiết phiếu xuất';

$maPX = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$maPX || $maPX <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin phiếu xuất
$sql = "
    SELECT
        px.maPX,
        px.ngayXuat,
        px.nguoiNhan,
        px.ghiChu,
        tk.hoTen AS nguoiLap
    FROM phieuxuat px
    INNER JOIN taikhoan tk ON px.maTK = tk.maTK
    WHERE px.maPX = :maPX
";

$stmt = $conn->prepare($sql);
$stmt->execute(['maPX' => $maPX]);

$phieuXuat = $stmt->fetch(PDO::FETCH_ASSOC);

// Kiểm tra phiếu xuất có tồn tại không
if (!$phieuXuat) {
    include '../includes/header.php';
    ?>

    <div class="card">
        <div class="alert-danger">
            Không tìm thấy phiếu xuất!
        </div>

        <a href="index.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Quay lại danh sách
        </a>
    </div>

    <?php
    include '../includes/footer.php';
    exit;
}

// Lấy danh sách hàng hóa trong phiếu xuất
$sqlChiTiet = "
    SELECT
        ct.maHang,
        hh.tenHang,
        hh.donViTinh,
        ct.soLuongXuat,
        ct.donGiaXuat,
        (ct.soLuongXuat * ct.donGiaXuat) AS thanhTien
    FROM chitietphieuxuat ct
    INNER JOIN hanghoa hh ON ct.maHang = hh.maHang
    WHERE ct.maPX = :maPX
    ORDER BY ct.maHang ASC
";

$stmtChiTiet = $conn->prepare($sqlChiTiet);
$stmtChiTiet->execute(['maPX' => $maPX]);

$dsChiTiet = $stmtChiTiet->fetchAll(PDO::FETCH_ASSOC);

// Tính tổng số lượng và tổng tiền
$tongSoLuong = 0;
$tongTien = 0;

foreach ($dsChiTiet as $item) {
    $tongSoLuong += (int)$item['soLuongXuat'];
    $tongTien += (float)$item['thanhTien'];
}

include '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Chi tiết phiếu xuất</h3>
        <p>Thông tin và danh sách hàng hóa đã xuất khỏi kho.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="card">
    <h3>Thông tin phiếu xuất</h3>

    <div class="table-responsive">
        <table class="table">
            <tbody>
                <tr>
                    <th style="width: 180px;">Mã phiếu</th>
                    <td>
                        <strong>
                            #PX<?= (int)$phieuXuat['maPX'] ?>
                        </strong>
                    </td>
                </tr>

                <tr>
                    <th>Ngày xuất</th>
                    <td>
                        <?= date('d/m/Y H:i', strtotime($phieuXuat['ngayXuat'])) ?>
                    </td>
                </tr>

                <tr>
                    <th>Người nhận</th>
                    <td>
                        <?= htmlspecialchars($phieuXuat['nguoiNhan'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>

                <tr>
                    <th>Người lập</th>
                    <td>
                        <?= htmlspecialchars($phieuXuat['nguoiLap'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>

                <tr>
                    <th>Ghi chú</th>
                    <td>
                        <?= htmlspecialchars($phieuXuat['ghiChu'] ?? '', ENT_QUOTES, 'UTF-8') ?: 'Không có' ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3>Danh sách mặt hàng xuất</h3>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã hàng</th>
                    <th>Tên hàng hóa</th>
                    <th>Đơn vị tính</th>
                    <th>Số lượng xuất</th>
                    <th>Đơn giá xuất</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($dsChiTiet) > 0): ?>

                    <?php foreach ($dsChiTiet as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars((string)$item['maHang'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['tenHang'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['donViTinh'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= number_format($item['soLuongXuat']) ?>
                            </td>

                            <td>
                                <?= number_format($item['donGiaXuat'], 0, ',', '.') ?> đ
                            </td>

                            <td>
                                <strong>
                                    <?= number_format($item['thanhTien'], 0, ',', '.') ?> đ
                                </strong>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 25px;">
                            Phiếu xuất chưa có mặt hàng nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4" style="text-align:right;">
                        Tổng cộng:
                    </th>

                    <th><?= number_format($tongSoLuong) ?></th>

                    <th></th>

                    <th>
                        <strong>
                            <?= number_format($tongTien, 0, ',', '.') ?> đ
                        </strong>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
