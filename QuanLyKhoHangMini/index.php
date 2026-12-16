
<?php
require_once 'includes/auth.php';
require_once 'config/ket_noi.php';

yeuCauDangNhap();

$tieuDe = 'Tổng quan';

// Xác định đường dẫn gốc
$duongDanGoc = layDuongDanGoc();

// Thống kê dữ liệu
$tongHang = $conn->query(
    "SELECT COUNT(*) FROM hanghoa"
)->fetchColumn();

$tongLoai = $conn->query(
    "SELECT COUNT(*) FROM loaihang"
)->fetchColumn();

$tongNhaCungCap = $conn->query(
    "SELECT COUNT(*) FROM nhacungcap"
)->fetchColumn();

$hangSapHet = $conn->query(
    "SELECT COUNT(*) FROM hanghoa
     WHERE soLuong <= mucTonToiThieu"
)->fetchColumn();

// Danh sách hàng hóa sắp hết
$sql = "SELECT h.maHang, h.tenHang, h.soLuong,
               h.mucTonToiThieu, l.tenLoai
        FROM hanghoa h
        LEFT JOIN loaihang l ON h.maLoai = l.maLoai
        WHERE h.soLuong <= h.mucTonToiThieu
        ORDER BY h.soLuong ASC
        LIMIT 5";

$danhSachSapHet = $conn->query($sql)->fetchAll();

require_once 'includes/header.php';
?>

<div class="tong-quan">

    <!-- Banner chào mừng -->
    <div class="banner-chao-mung">
        <div>
            <span class="nhan-chao">HỆ THỐNG QUẢN LÝ KHO</span>

            <h2>
                Xin chào,
                <?= htmlspecialchars($_SESSION['ho_ten'] ?? 'Người dùng') ?>!
            </h2>

            <p>
                Chào mừng bạn đến với hệ thống quản lý kho hàng mini.
                Chúc bạn có một ngày làm việc hiệu quả!
            </p>
        </div>

        <div class="anh-minh-hoa">
            <i class="fa-solid fa-warehouse"></i>
        </div>
    </div>

    <!-- Các thẻ thống kê -->
    <div class="luoi-thong-ke">

        <div class="the-thong-ke">
            <div class="bieu-tuong mau-tim">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div>
                <p>Tổng hàng hóa</p>
                <h3><?= number_format($tongHang) ?></h3>
            </div>
        </div>

        <div class="the-thong-ke">
            <div class="bieu-tuong mau-xanh">
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <div>
                <p>Loại hàng</p>
                <h3><?= number_format($tongLoai) ?></h3>
            </div>
        </div>

        <div class="the-thong-ke">
            <div class="bieu-tuong mau-cam">
                <i class="fa-solid fa-truck-field"></i>
            </div>

            <div>
                <p>Nhà cung cấp</p>
                <h3><?= number_format($tongNhaCungCap) ?></h3>
            </div>
        </div>

        <div class="the-thong-ke">
            <div class="bieu-tuong mau-do">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
                <p>Hàng sắp hết</p>
                <h3><?= number_format($hangSapHet) ?></h3>
            </div>
        </div>

    </div>

    <!-- Khu vực nội dung -->
    <div class="khu-vuc-tong-quan">

        <!-- Cảnh báo tồn kho -->
        <div class="khung-tong-quan">

            <div class="tieu-de-khung">
                <div>
                    <h3>Cảnh báo tồn kho</h3>
                    <p>
                        Các mặt hàng có số lượng bằng hoặc thấp hơn mức tối thiểu
                    </p>
                </div>

                <span class="nhan-canh-bao">
                    <?= number_format($hangSapHet) ?> mặt hàng
                </span>
            </div>

            <div class="bang-tong-quan">
                <table>
                    <thead>
                        <tr>
                            <th>Mã hàng</th>
                            <th>Tên hàng</th>
                            <th>Loại hàng</th>
                            <th>Số lượng</th>
                            <th>Mức tối thiểu</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($danhSachSapHet) > 0): ?>

                            <?php foreach ($danhSachSapHet as $hang): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars((string)$hang['maHang'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($hang['tenHang']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($hang['tenLoai'] ?? '') ?>
                                    </td>

                                    <td>
                                        <strong class="so-luong-thap">
                                            <?= $hang['soLuong'] ?>
                                        </strong>
                                    </td>

                                    <td><?= $hang['mucTonToiThieu'] ?></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="khong-co-du-lieu">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Kho hiện không có mặt hàng nào sắp hết.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Truy cập nhanh -->
        <div class="khung-truy-cap">

            <h3>Truy cập nhanh</h3>
            <p>Các chức năng thường dùng</p>

            <a href="<?= $duongDanGoc ?>/hanghoa/index.php">
                <span class="icon-truy-cap">
                    <i class="fa-solid fa-box"></i>
                </span>

                <span>
                    <strong>Quản lý hàng hóa</strong>
                    <small>Xem, thêm và cập nhật hàng hóa</small>
                </span>

                <i class="fa-solid fa-chevron-right mui-ten"></i>
            </a>

            <?php if (($_SESSION['vai_tro'] ?? '') === 'admin'): ?>

                <a href="<?= $duongDanGoc ?>/taikhoan/index.php">
                    <span class="icon-truy-cap">
                        <i class="fa-solid fa-users"></i>
                    </span>

                    <span>
                        <strong>Quản lý tài khoản</strong>
                        <small>Xem danh sách tài khoản hệ thống</small>
                    </span>

                    <i class="fa-solid fa-chevron-right mui-ten"></i>
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
