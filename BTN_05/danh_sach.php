
<?php
// Hien thi danh sach hang hoa
require_once 'ket_noi.php';

// Lay danh sach hang hoa tu CSDL
$sql = "SELECT h.mahang, h.tenhang, l.tenloai,
               h.donvitinh, h.dongia, h.soluong
        FROM hanghoa h
        INNER JOIN loaihang l ON h.maloai = l.maloai
        ORDER BY h.mahang DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$dsHangHoa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách hàng hóa</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>DANH SÁCH HÀNG HÓA</h2>

    <?php if (count($dsHangHoa) > 0): ?>

        <table>
            <tr>
                <th>Mã hàng</th>
                <th>Tên hàng</th>
                <th>Loại hàng</th>
                <th>Đơn vị tính</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
            </tr>

            <?php foreach ($dsHangHoa as $hang): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$hang['mahang']) ?></td>
                    <td><?= htmlspecialchars($hang['tenhang']) ?></td>
                    <td><?= htmlspecialchars($hang['tenloai']) ?></td>
                    <td><?= htmlspecialchars($hang['donvitinh']) ?></td>
                    <td><?= number_format((float)$hang['dongia'], 0, ',', '.') ?> VNĐ</td>
                    <td><?= htmlspecialchars((string)$hang['soluong']) ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Hiện chưa có hàng hóa nào trong kho.</p>

    <?php endif; ?>

    <p><a href="index.php">Quay lại trang chủ</a></p>
    <p><a href="them_hanghoa.php">Thêm hàng hóa mới</a></p>

</div>

</body>
</html>
