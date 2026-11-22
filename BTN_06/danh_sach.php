
<?php
require_once 'ket_noi.php';

// Lay danh sach hang hoa dang hoat dong
$sql = "SELECT h.mahang, h.tenhang, l.tenloai,
               h.donvitinh, h.dongia, h.soluong
        FROM hanghoa h
        INNER JOIN loaihang l ON h.maloai = l.maloai
        WHERE h.trangthai = 1
        ORDER BY h.mahang DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$dsHangHoa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sach hang hoa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>DANH SACH HANG HOA</h1>

    <p>
        <a href="index.php">Trang chủ</a> |
        <a href="them_hanghoa.php">Thêm hàng hoá</a> |
        <a href="thung_rac.php">Thùng rác</a>
    </p>

    <?php if (isset($_GET['thongbao'])): ?>
        <?php if ($_GET['thongbao'] == 'xoa_thanh_cong'): ?>
            <p style="color: green;">Da chuyen hang hoa vao thung rac!</p>
        <?php elseif ($_GET['thongbao'] == 'khong_tim_thay'): ?>
            <p style="color: red;">Khong tim thay hang hoa!</p>
        <?php elseif ($_GET['thongbao'] == 'ma_khong_hop_le'): ?>
            <p style="color: red;">Ma hang hoa khong hop le!</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (count($dsHangHoa) > 0): ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Ma hang</th>
                <th>Ten hang</th>
                <th>Loai hang</th>
                <th>Don vi tinh</th>
                <th>Don gia</th>
                <th>So luong</th>
                <th>Thao tac</th>
            </tr>

            <?php foreach ($dsHangHoa as $hang): ?>
                <tr>
                    <td><?= htmlspecialchars($hang['mahang']) ?></td>
                    <td><?= htmlspecialchars($hang['tenhang']) ?></td>
                    <td><?= htmlspecialchars($hang['tenloai']) ?></td>
                    <td><?= htmlspecialchars($hang['donvitinh']) ?></td>
                    <td><?= number_format($hang['dongia']) ?> VNĐ</td>
                    <td><?= htmlspecialchars($hang['soluong']) ?></td>
                    <td>
                        <a href="sua_hanghoa.php?mahang=<?= urlencode($hang['mahang']) ?>">
                            <button type="button">Sửa</button>
                        </a>

                        <form action="xoa_hanghoa.php"
                              method="POST"
                              onsubmit="return confirm('Bạn có chắc chắn muốn chuyển hàng hóa này vào thùng rác?');"
                              style="display:inline;">

                            <input type="hidden" name="mahang"
                                   value="<?= htmlspecialchars($hang['mahang']) ?>">

                            <button type="submit">Xoá</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>
        <p>Chua co hang hoa nao trong danh sach.</p>
    <?php endif; ?>

</div>

</body>
</html>
