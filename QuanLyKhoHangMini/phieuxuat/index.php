
<?php
require_once '../includes/auth.php';
yeuCauVaiTro(['admin', 'nhanvien']);

require_once '../config/ket_noi.php';

$tieuDe = 'Quản lý phiếu xuất';

$tuKhoa = trim($_GET['tuKhoa'] ?? '');

$sql = "
    SELECT 
        px.maPX AS maPX,
        px.ngayXuat AS ngayXuat,
        px.nguoiNhan AS nguoiNhan,
        px.ghiChu AS ghiChu,
        tk.hoTen AS nguoiLap,
        COUNT(ct.maHang) AS soMatHang,
        COALESCE(SUM(ct.soLuongXuat), 0) AS tongSoLuong,
        COALESCE(SUM(ct.soLuongXuat * ct.donGiaXuat), 0) AS tongTien
    FROM phieuxuat px
    INNER JOIN taikhoan tk ON px.maTK = tk.maTK
    LEFT JOIN chitietphieuxuat ct ON px.maPX = ct.maPX
    WHERE (
        CAST(px.maPX AS CHAR) LIKE :tuKhoa
        OR px.nguoiNhan LIKE :tuKhoa
        OR tk.hoTen LIKE :tuKhoa
    )
    GROUP BY px.maPX, px.ngayXuat, px.nguoiNhan, px.ghiChu, tk.hoTen
    ORDER BY px.ngayXuat DESC, px.maPX DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'tuKhoa' => '%' . $tuKhoa . '%'
]);

$dsPhieuXuat = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h3>Quản lý phiếu xuất</h3>
        <p>Theo dõi các phiếu xuất hàng khỏi kho.</p>
    </div>

    <a href="them.php" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Lập phiếu xuất
    </a>
</div>

<div class="card">
    <h3>Danh sách phiếu xuất</h3>

    <form method="GET" class="form-tim-kiem">
        <input
            type="text"
            name="tuKhoa"
            placeholder="Tìm theo mã phiếu, người nhận hoặc người lập..."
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
        <table>
            <thead>
                <tr>
                    <th>Mã phiếu</th>
                    <th>Ngày xuất</th>
                    <th>Người nhận</th>
                    <th>Người lập</th>
                    <th>Số mặt hàng</th>
                    <th>Tổng số lượng</th>
                    <th>Tổng tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($dsPhieuXuat) > 0): ?>

                    <?php foreach ($dsPhieuXuat as $phieu): ?>
                        <tr>
                            <td>
                                <strong>#PX<?= (int)$phieu['maPX'] ?></strong>
                            </td>

                            <td>
                                <?= date('d/m/Y H:i', strtotime($phieu['ngayXuat'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($phieu['nguoiNhan'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($phieu['nguoiLap'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td><?= (int)$phieu['soMatHang'] ?></td>

                            <td><?= number_format($phieu['tongSoLuong']) ?></td>

                            <td>
                                <strong>
                                    <?= number_format($phieu['tongTien'], 0, ',', '.') ?> đ
                                </strong>
                            </td>

                            <td>
                                <a
                                    href="chi_tiet.php?id=<?= (int)$phieu['maPX'] ?>"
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
                        <td colspan="8" style="text-align: center; padding: 25px;">
                            Chưa có phiếu xuất nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
