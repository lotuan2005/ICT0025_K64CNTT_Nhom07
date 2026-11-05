<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
<?php
// Khai bao bien
$trangThai = 1;
$soLuong = 5;

// Hien thi nhan trang thai
echo "<h3>Trang thai:</h3>";

if ($trangThai == 1) {
    echo "Mới tạo";
} elseif ($trangThai == 2) {
    echo "Đang xử lý";
} else {
    echo "Không xác định";
}

// Hien thi danh sach cong viec
echo "<h3>Danh sach cong viec:</h3>";

for ($i = 1; $i <= $soLuong; $i++) {
    echo "Công việc " . $i . "<br>";
}
?>
</body>
</html>