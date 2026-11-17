
<?php
session_start();

$daDangNhap = isset($_SESSION["dang_nhap"]) && $_SESSION["dang_nhap"] == true;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Warehouse - Quản lý kho hàng</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="home-container">

    <div class="brand">
        <div class="brand-icon">MW</div>
        <span>MINI WAREHOUSE</span>
    </div>

    <div class="home-content">

        <div class="home-text">

            <p class="sub-title">WAREHOUSE MANAGEMENT SYSTEM</p>

            <?php if ($daDangNhap): ?>

                <h1>Xin chào,<br>
                    <?= htmlspecialchars($_SESSION["ten_hien_thi"]) ?>!
                </h1>

                <p class="description">
                    Bạn đã đăng nhập thành công vào hệ thống
                    quản lý kho hàng mini.
                </p>

            <?php else: ?>

                <h1>Quản lý kho hàng<br>
                    <span>thông minh hơn.</span>
                </h1>

                <p class="description">
                    Hệ thống hỗ trợ quản lý hàng hóa,
                    theo dõi nhập kho, xuất kho và kiểm soát
                    số lượng hàng tồn một cách đơn giản, hiệu quả.
                </p>

                <div class="home-buttons">
                    <a href="dang_nhap.php" class="btn-primary">
                        Đăng nhập →
                    </a>

                    <a href="dang_ky.php" class="btn-secondary">
                        Tạo tài khoản
                    </a>
                </div>

            <?php endif; ?>

        </div>

        <div class="home-illustration">

            <div class="warehouse-card">

                <div class="warehouse-header">
                    <span>📦</span>
                    <span>WAREHOUSE</span>
                </div>

                <div class="warehouse-box box-one">
                    <span>📦</span>
                </div>

                <div class="warehouse-box box-two">
                    <span>📦</span>
                </div>

                <div class="warehouse-box box-three">
                    <span>📦</span>
                </div>

                <div class="warehouse-footer">
                    <span>QUẢN LÝ KHO HÀNG</span>
                    <span>● SYSTEM ONLINE</span>
                </div>

            </div>

        </div>

    </div>

    <div class="home-footer">
        <span>MINI WAREHOUSE © 2026</span>
        <span>ĐƠN GIẢN - HIỆU QUẢ - TIỆN LỢI</span>
    </div>

</div>

</body>
</html>
