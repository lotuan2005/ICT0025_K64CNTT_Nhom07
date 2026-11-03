<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Biến trong PHP</title>
</head>
<body>

<?php
// Khai bao cac bien thong tin hang hoa
$maHang = "SP001";
$tenHang = "Ban phim";
$soLuong = 10;
$donGia = 150000;

// Thay doi gia tri bien soLuong
$soLuong = 15;

// Tinh thanh tien
$thanhTien = $soLuong * $donGia;

// Hien thi thong tin
echo "<h1>QUAN LY KHO HANG MINI</h1>";
echo "<h2>THONG TIN HANG HOA</h2>";

echo "Ma hang: $maHang<br>";
echo "Ten hang: $tenHang<br>";
echo "So luong: $soLuong<br>";
echo "Don gia: $donGia VNĐ<br>";
echo "Thanh tien: $thanhTien VNĐ<br>";

?>

</body>
</html>