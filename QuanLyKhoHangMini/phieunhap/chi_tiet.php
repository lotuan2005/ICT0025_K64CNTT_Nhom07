
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Chi tiết phiếu nhập';

$maPN = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$maPN || $maPN <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin phiếu nhập
$sql = "
    SELECT
        pn.mapn,
        pn.ngaynhap,
        pn.ghichu,
        ncc.tenncc,
        tk.hoten
    FROM phieunhap pn
    INNER JOIN nhacungcap ncc ON pn.mancc = ncc.mancc
    INNER JOIN taikhoan tk ON pn.matk = tk.matk
    WHERE pn.mapn = :mapn
";

$stmt = $conn->prepare($sql);
$stmt->execute(['mapn' => $maPN]);

$phieuNhap = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$phieuNhap) {
    include '../includes/header.php';
    ?>

    <div class="card">
        <div class="alert alert-danger">
            Không tìm thấy phiếu nhập!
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

// Lấy danh sách mặt hàng trong phiếu
$sqlChiTiet = "
    SELECT
        ct.mahang,
        hh.tenhang,
        hh.donvitinh,
        ct.soluongnhap,
        ct.dongianhap,
        (ct.soluongnhap * ct.dongianhap) AS thanhTien
    FROM chitietphieunhap ct
    INNER JOIN hanghoa hh ON ct.mahang = hh.mahang
    WHERE ct.mapn = :mapn
    ORDER BY ct.mahang ASC
";

$stmtChiTiet = $conn->prepare($sqlChiTiet);
$stmtChiTiet->execute(['mapn' => $maPN]);

$dsChiTiet = $stmtChiTiet->fetchAll(PDO::FETCH_ASSOC);

$tongSoLuong = 0;
$tongTien = 0;

foreach ($dsChiTiet as $item) {
    $tongSoLuong += (int)$item['soluongnhap'];
    $tongTien += (float)$item['thanhTien'];
}

include '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Chi tiết phiếu nhập</h3>
        <p>Thông tin và danh sách hàng hóa của phiếu nhập.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại
    </a>
</div>

<div class="card">
    <h3>Thông tin phiếu nhập</h3>

    <div class="table-responsive">
        <table class="table">
            <tbody>
                <tr>
                    <th style="width: 180px;">Mã phiếu</th>
                    <td>
                        <strong>
                            PN<?= str_pad($phieuNhap['mapn'], 4, '0', STR_PAD_LEFT) ?>
                        </strong>
                    </td>
                </tr>

                <tr>
                    <th>Ngày nhập</th>
                    <td>
                        <?= date('d/m/Y H:i', strtotime($phieuNhap['ngaynhap'])) ?>
                    </td>
                </tr>

                <tr>
                    <th>Nhà cung cấp</th>
                    <td>
                        <?= htmlspecialchars($phieuNhap['tenncc'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>

                <tr>
                    <th>Người lập</th>
                    <td>
                        <?= htmlspecialchars($phieuNhap['hoten'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>

                <tr>
                    <th>Ghi chú</th>
                    <td>
                        <?= htmlspecialchars($phieuNhap['ghichu'] ?? '', ENT_QUOTES, 'UTF-8') ?: 'Không có' ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3>Danh sách mặt hàng nhập</h3>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã hàng</th>
                    <th>Tên hàng hóa</th>
                    <th>Đơn vị tính</th>
                    <th>Số lượng nhập</th>
                    <th>Đơn giá nhập</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($dsChiTiet) > 0): ?>

                    <?php foreach ($dsChiTiet as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars((string)$item['mahang'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['tenhang'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['donvitinh'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= number_format($item['soluongnhap']) ?>
                            </td>

                            <td>
                                <?= number_format($item['dongianhap'], 0, ',', '.') ?> đ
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
                            Phiếu nhập chưa có mặt hàng nào.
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
