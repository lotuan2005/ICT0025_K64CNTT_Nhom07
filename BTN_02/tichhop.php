
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý công việc</title>
</head>
<body>

<?php
$trangThai = 1;
$soLuong = 5;

// Hiển thị trạng thái
echo "<h3>Trạng thái:</h3>";

if ($trangThai == 1) {
    echo "Mới tạo";
} elseif ($trangThai == 2) {
    echo "Đang xử lý";
} else {
    echo "Không xác định";
}

// Hiển thị danh sách công việc
echo "<h3>Danh sách công việc:</h3>";

for ($i = 1; $i <= $soLuong; $i++) {
    echo "Công việc " . $i . "<br>";
}
?>

</body>
</html>
