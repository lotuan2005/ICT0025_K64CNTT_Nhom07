<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Toan tu trong PHP</title>
</head>
<body>

<?php
// Khai bao hai so khac 0
$a = 20;
$b = 5;

echo "<h1>QUAN LY KHO HANG MINI</h1>";
echo "<h2>TOAN TU SO HOC</h2>";

echo "So a = $a, So b = $b<br>";

echo "Cong: " . ($a + $b) . "<br>";
echo "Tru: " . ($a - $b) . "<br>";
echo "Nhan: " . ($a * $b) . "<br>";
echo "Chia: " . ($a / $b) . "<br>";
echo "Chia lay du: " . ($a % $b) . "<br>";

// Phep gan ket hop
echo "<h2>TOAN TU GAN</h2>";

$soLuong = 10;
$soLuong += 5;

echo "So luong sau khi cong them 5: $soLuong<br>";

// Toan tu so sanh
echo "<h2>TOAN TU SO SANH</h2>";

$x = 5;
$y = "5";

echo "So sanh 5 == \"5\": ";
var_dump($x == $y);
echo "<br>";

echo "So sanh 5 === \"5\": ";
var_dump($x === $y);
echo "<br>";

// Toan tu logic
echo "<h2>TOAN TU LOGIC</h2>";

$kiemTraSoLuong = 10;
$kiemTraGia = 150000;

$ketQua = ($kiemTraSoLuong > 0 && $kiemTraGia > 0);

echo "Hang hoa hop le: ";
var_dump($ketQua);

?>

</body>
</html>