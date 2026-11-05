<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hằng số trong PHP</title>
</head>
<body>

<?php
// Khai bao hang so
const DON_VI_TIEN = "VNĐ";

// Khai bao bien thong tin hang hoa
$tenHang = "Ban phim";
$soLuong = 10;
$donGia = 150000;

// Tinh thanh tien
$thanhTien = $soLuong * $donGia;

// Hien thi thong tin
echo "<h1>QUAN LY KHO HANG MINI</h1>";
echo "<h2>THONG TIN HANG HOA</h2>";

echo "Ten hang: $tenHang<br>";
echo "So luong: $soLuong<br>";
echo "Don gia: $donGia " . DON_VI_TIEN . "<br>";
echo "Thanh tien: $thanhTien " . DON_VI_TIEN;

?>

</body>
</html>