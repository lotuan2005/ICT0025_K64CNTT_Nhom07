
<?php
$duongDan = $_SERVER['PHP_SELF'];
$vaiTro = $_SESSION['vai_tro'] ?? '';

// Xác định đường dẫn gốc nếu chưa được khai báo
if (!isset($duongDanGoc)) {
    $tenMien = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $duongDanGoc = in_array($tenMien, ['localhost', '127.0.0.1'])
        ? '/BAI_TAP_LON'
        : '';
}

$laTrangTongQuan =
    strpos($duongDan, '/hanghoa/') === false &&
    strpos($duongDan, '/nhacungcap/') === false &&
    strpos($duongDan, '/taikhoan/') === false &&
    strpos($duongDan, '/phieunhap/') === false &&
    strpos($duongDan, '/phieuxuat/') === false &&
    strpos($duongDan, '/thongke/') === false;
?>

<nav class="menu-chinh">

    <p class="nhan-menu">MENU CHÍNH</p>

    <a href="<?= $duongDanGoc ?>/index.php"
       class="<?= $laTrangTongQuan ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
        <span>Tổng quan</span>
    </a>

    <a href="<?= $duongDanGoc ?>/hanghoa/index.php"
       class="<?= strpos($duongDan, '/hanghoa/') !== false ? 'active' : '' ?>">
        <i class="fa-solid fa-box"></i>
        <span>Quản lý hàng hóa</span>
    </a>

    <a href="<?= $duongDanGoc ?>/phieunhap/index.php"
       class="<?= strpos($duongDan, '/phieunhap/') !== false ? 'active' : '' ?>">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>Quản lý phiếu nhập</span>
    </a>

    <a href="<?= $duongDanGoc ?>/phieuxuat/index.php"
       class="<?= strpos($duongDan, '/phieuxuat/') !== false ? 'active' : '' ?>">
        <i class="fa-solid fa-truck"></i>
        <span>Quản lý phiếu xuất</span>
    </a>

    <?php if ($vaiTro === 'admin'): ?>

        <a href="<?= $duongDanGoc ?>/thongke/index.php"
           class="<?= strpos($duongDan, '/thongke/') !== false ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-column"></i>
            <span>Thống kê kho</span>
        </a>

        <p class="nhan-menu">QUẢN TRỊ</p>

        <a href="<?= $duongDanGoc ?>/nhacungcap/index.php"
           class="<?= strpos($duongDan, '/nhacungcap/') !== false ? 'active' : '' ?>">
            <i class="fa-solid fa-truck-field"></i>
            <span>Quản lý nhà cung cấp</span>
        </a>

        <a href="<?= $duongDanGoc ?>/taikhoan/index.php"
           class="<?= strpos($duongDan, '/taikhoan/') !== false ? 'active' : '' ?>">
            <i class="fa-solid fa-users"></i>
            <span>Quản lý tài khoản</span>
        </a>

    <?php endif; ?>

    <p class="nhan-menu">TÀI KHOẢN</p>

    <form action="<?= $duongDanGoc ?>/dang_xuat.php" method="POST">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit" class="nut-dang-xuat">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Đăng xuất</span>
        </button>
    </form>

</nav>
