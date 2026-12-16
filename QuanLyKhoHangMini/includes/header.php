
<?php
$tieuDe = $tieuDe ?? 'Quản lý kho hàng mini';

// Xác định đường dẫn gốc theo môi trường
$tenMien = $_SERVER['HTTP_HOST'] ?? 'localhost';

$duongDanGoc = in_array($tenMien, ['localhost', '127.0.0.1'])
    ? '/BAI_TAP_LON'
    : '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tieuDe) ?></title>

    <!-- Kết nối CSS -->
    <link rel="stylesheet"
          href="<?= $duongDanGoc ?>/assets/style.css?v=4">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="khung-website">

    <!-- Thanh menu bên trái -->
    <aside class="thanh-ben">

        <div class="thuong-hieu">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>QUẢN LÝ KHO MINI</span>
        </div>

        <?php include __DIR__ . '/menu.php'; ?>

    </aside>

    <!-- Khu vực nội dung -->
    <main class="noi-dung">

        <header class="thanh-tren">

            <h2><?= htmlspecialchars($tieuDe) ?></h2>

            <div class="thong-tin-nguoi-dung">
                <i class="fa-solid fa-circle-user"></i>

                <span>
                    <?= htmlspecialchars($_SESSION['ho_ten'] ?? 'Người dùng') ?>
                </span>
            </div>

        </header>

        <section class="noi-dung-chinh">
