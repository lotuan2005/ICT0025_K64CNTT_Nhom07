<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kieu du lieu trong PHP</title>
</head>
<body>

<?php
// Khai bao cac bien voi cac kieu du lieu khac nhau
$tenHang = "Ban phim";
$soLuong = 10;
$donGia = 150000.5;
$conHang = true;
$ghiChu = null;

// Hien thi kieu du lieu bang var_dump()
echo "<h2>KIEM TRA KIEU DU LIEU</h2>";

echo "Chuoi: ";
var_dump($tenHang);
echo "<br>";

echo "So nguyen: ";
var_dump($soLuong);
echo "<br>";

echo "So thuc: ";
var_dump($donGia);
echo "<br>";

echo "Boolean: ";
var_dump($conHang);
echo "<br>";

echo "NULL: ";
var_dump($ghiChu);
echo "<br>";

// Ep kieu chuoi so sang so nguyen
$chuoiSo = "12";
$soNguyen = (int)$chuoiSo;

echo "<h2>EP KIEU DU LIEU</h2>";
echo "Gia tri ban dau: ";
var_dump($chuoiSo);
echo "<br>";

echo "Sau khi ep sang so nguyen: ";
var_dump($soNguyen);
?>

</body>
</html>