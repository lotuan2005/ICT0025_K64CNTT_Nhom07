<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
<?php
$soLuong = 5;

for ($i = 1; $i <= $soLuong; $i++) {
    echo "Công việc " . $i . "<br>";
}
?>
<?php
$trangThai = 1;
if ($trangThai == 1) {
    echo "Mới tạo";
} elseif ($trangThai == 2) {
    echo "Đang xử lý";
} else {
    echo "Không xác định";
}
?>
</body>
</html>