
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Quản lý phiếu nhập';

$tuKhoa = trim($_GET['tuKhoa'] ?? '');

$sql = "
    SELECT
        pn.mapn,
        pn.ngaynhap,
        pn.ghichu,
        ncc.tenncc,
        tk.hoten,
        COUNT(ct.mahang) AS soMatHang,
        COALESCE(SUM(ct.soluongnhap), 0) AS tongSoLuong,
        COALESCE(SUM(ct.soluongnhap * ct.dongianhap), 0) AS tongTien
    FROM phieunhap pn
    INNER JOIN nhacungcap ncc ON pn.mancc = ncc.mancc
    INNER JOIN taikhoan tk ON pn.matk = tk.matk
    LEFT JOIN chitietphieunhap ct ON pn.mapn = ct.mapn
    WHERE (
        CAST(pn.mapn AS CHAR) LIKE :tuKhoa
        OR ncc.tenncc LIKE :tuKhoa2
        OR tk.hoten LIKE :tuKhoa3
    )
    GROUP BY
        pn.mapn,
        pn.ngaynhap,
        pn.ghichu,
        ncc.tenncc,
        tk.hoten
    ORDER BY pn.ngaynhap DESC, pn.mapn DESC
";

$stmt = $conn->prepare($sql);
$tuKhoaTim = '%' . $tuKhoa . '%';

$stmt->execute([
    'tuKhoa' => $tuKhoaTim,
    'tuKhoa2' => $tuKhoaTim,
    'tuKhoa3' => $tuKhoaTim
]);

$dsPhieuNhap = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Danh sách phiếu nhập</h3>
        <p>Quản lý các phiếu nhập hàng vào kho.</p>
    </div>

    <a href="them.php" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tạo phiếu nhập
    </a>
</div>

<div class="card">
    <form method="GET" class="form-tim-kiem">
        <input
            type="text"
            name="tuKhoa"
            placeholder="Tìm theo mã phiếu, nhà cung cấp hoặc nhân viên..."
            value="<?= htmlspecialchars($tuKhoa, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
            Tìm kiếm
        </button>

        <a href="index.php" class="btn btn-secondary">
            Làm mới
        </a>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã phiếu</th>
                    <th>Ngày nhập</th>
                    <th>Nhà cung cấp</th>
                    <th>Người lập</th>
                    <th>Số mặt hàng</th>
                    <th>Tổng số lượng</th>
                    <th>Tổng tiền</th>
                    <th>Ghi chú</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($dsPhieuNhap) > 0): ?>

                    <?php foreach ($dsPhieuNhap as $phieu): ?>
                        <tr>
                            <td>
                                <strong>PN<?= str_pad($phieu['mapn'], 4, '0', STR_PAD_LEFT) ?></strong>
                            </td>

                            <td>
                                <?= date('d/m/Y H:i', strtotime($phieu['ngaynhap'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($phieu['tenncc'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($phieu['hoten'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td><?= (int)$phieu['soMatHang'] ?></td>

                            <td><?= number_format($phieu['tongSoLuong']) ?></td>

                            <td>
                                <strong>
                                    <?= number_format($phieu['tongTien'], 0, ',', '.') ?> đ
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($phieu['ghichu'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <a
                                    href="chi_tiet.php?id=<?= (int)$phieu['mapn'] ?>"
                                    class="btn btn-secondary"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                    Chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Chưa có phiếu nhập nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
