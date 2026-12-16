
<?php
require_once '../includes/auth.php';

// Chỉ Admin được xem thống kê kho
yeuCauVaiTro(['admin']);

require_once '../config/ket_noi.php';

$tieuDe = 'Thống kê kho';

// Tổng số mặt hàng
$tongMatHang = $conn->query("
    SELECT COUNT(*) FROM hanghoa
")->fetchColumn();

// Tổng số lượng hàng tồn
$tongSoLuong = $conn->query("
    SELECT COALESCE(SUM(soLuong), 0) FROM hanghoa
")->fetchColumn();

// Tổng giá trị hàng tồn
$tongGiaTri = $conn->query("
    SELECT COALESCE(SUM(soLuong * donGia), 0) FROM hanghoa
")->fetchColumn();

// Số mặt hàng sắp hết hoặc đã hết
$soHangSapHet = $conn->query("
    SELECT COUNT(*)
    FROM hanghoa
    WHERE soLuong <= mucTonToiThieu
")->fetchColumn();

// Danh sách hàng sắp hết
$sqlSapHet = "
    SELECT maHang, tenHang, donViTinh, soLuong, mucTonToiThieu
    FROM hanghoa
    WHERE soLuong <= mucTonToiThieu
    ORDER BY soLuong ASC
";

$hangSapHet = $conn->query($sqlSapHet)->fetchAll(PDO::FETCH_ASSOC);

// Thống kê số lượng theo loại hàng
$sqlLoai = "
    SELECT 
        lh.tenLoai,
        COUNT(hh.maHang) AS soMatHang,
        COALESCE(SUM(hh.soLuong), 0) AS tongSoLuong
    FROM loaihang lh
    LEFT JOIN hanghoa hh ON lh.maLoai = hh.maLoai
    GROUP BY lh.maLoai, lh.tenLoai
    ORDER BY tongSoLuong DESC
";

$thongKeLoai = $conn->query($sqlLoai)->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="tieu-de-trang">
    <div>
        <h2>Thống kê kho hàng</h2>
        <p>Theo dõi tình hình hàng hóa và số lượng tồn kho.</p>
    </div>
</div>

<div class="thong-ke-grid">
    <div class="card-thong-ke">
        <div class="icon-thong-ke xanh">
            <i class="fa-solid fa-boxes-stacked"></i>
        </div>
        <div>
            <p>Tổng mặt hàng</p>
            <h3><?= number_format($tongMatHang) ?></h3>
        </div>
    </div>

    <div class="card-thong-ke">
        <div class="icon-thong-ke xanh-duong">
            <i class="fa-solid fa-cubes"></i>
        </div>
        <div>
            <p>Tổng số lượng tồn</p>
            <h3><?= number_format($tongSoLuong) ?></h3>
        </div>
    </div>

    <div class="card-thong-ke">
        <div class="icon-thong-ke cam">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <p>Hàng sắp hết</p>
            <h3><?= number_format($soHangSapHet) ?></h3>
        </div>
    </div>

    <div class="card-thong-ke">
        <div class="icon-thong-ke tim">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div>
            <p>Giá trị tồn kho</p>
            <h3><?= number_format($tongGiaTri, 0, ',', '.') ?> đ</h3>
        </div>
    </div>
</div>

<div class="card">
    <h3>Danh sách hàng sắp hết</h3>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mã hàng</th>
                    <th>Tên hàng</th>
                    <th>Đơn vị tính</th>
                    <th>Số lượng tồn</th>
                    <th>Mức tồn tối thiểu</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($hangSapHet) > 0): ?>

                    <?php foreach ($hangSapHet as $hang): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars(
                                    (string)$hang['maHang'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $hang['tenHang'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $hang['donViTinh'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= number_format($hang['soLuong']) ?>
                            </td>

                            <td>
                                <?= number_format($hang['mucTonToiThieu']) ?>
                            </td>

                            <td>
                                <?php if ($hang['soLuong'] == 0): ?>
                                    <span class="trang-thai het-hang">
                                        Hết hàng
                                    </span>
                                <?php else: ?>
                                    <span class="trang-thai sap-het">
                                        Sắp hết
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Không có mặt hàng nào sắp hết.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3>Thống kê theo loại hàng</h3>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Loại hàng</th>
                    <th>Số mặt hàng</th>
                    <th>Tổng số lượng tồn</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($thongKeLoai as $loai): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars(
                                $loai['tenLoai'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= number_format($loai['soMatHang']) ?>
                        </td>

                        <td>
                            <?= number_format($loai['tongSoLuong']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($thongKeLoai) === 0): ?>
                    <tr>
                        <td colspan="3" style="text-align:center;">
                            Chưa có dữ liệu thống kê.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
