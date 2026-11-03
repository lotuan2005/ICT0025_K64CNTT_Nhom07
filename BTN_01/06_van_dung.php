<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Van dung PHP</title>
</head>
<body>

<?php
// Khai bao hang so ty le phi
const TY_LE_PHI = 0.05;

// Khai bao thong tin mat hang
$tenHang = "Ban phim";
$soLuong = 3;
$donGia = 25000;

// Tinh tien hang, tien phi va tong tien
$tienHang = $soLuong * $donGia;
$tienPhi = $tienHang * TY_LE_PHI;
$tongTien = $tienHang + $tienPhi;

// Hien thi ket qua
echo "<h1>QUAN LY KHO HANG MINI</h1>";
echo "<h2>THONG TIN NHAP HANG</h2>";

echo "Ten hang: $tenHang<br>";
echo "So luong: $soLuong<br>";
echo "Don gia: " . number_format($donGia, 0, ',', '.') . " VNĐ<br>";

echo "<h2>KET QUA TINH TOAN</h2>";

echo "Tien hang: " . number_format($tienHang, 0, ',', '.') . " VNĐ<br>";
echo "Ty le phi: " . (TY_LE_PHI * 100) . "%<br>";
echo "Tien phi: " . number_format($tienPhi, 0, ',', '.') . " VNĐ<br>";
echo "Tong tien: " . number_format($tongTien, 0, ',', '.') . " VNĐ";

?>

</body>
</html>