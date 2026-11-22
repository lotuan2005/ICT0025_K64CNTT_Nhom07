
<?php
require_once 'ket_noi.php';

// Lay danh sach hang hoa da xoa
$sql = "SELECT h.mahang, h.tenhang, l.tenloai,
               h.donvitinh, h.dongia, h.soluong
        FROM hanghoa h
        INNER JOIN loaihang l ON h.maloai = l.maloai
        WHERE h.trangthai = 0
        ORDER BY h.mahang DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$dsHangHoa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thung rac hang hoa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>THUNG RAC HANG HOA</h1>

    <p>
        <a href="danh_sach.php">Quay lai danh sach hang hoa</a>
    </p>

    <?php if (isset($_GET['thongbao']) && $_GET['thongbao'] == 'khoi_phuc_thanh_cong'): ?>
        <p style="color: green;">Khoi phuc hang hoa thanh cong!</p>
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
                        <form action="khoi_phuc_hanghoa.php"
                              method="POST"
                              onsubmit="return confirm('Ban co chac chan muon khoi phuc hang hoa nay?');">

                            <input type="hidden" name="mahang"
                                   value="<?= htmlspecialchars($hang['mahang']) ?>">

                            <button type="submit">Khoi phuc</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php else: ?>
        <p>Thung rac hien chua co hang hoa nao.</p>
    <?php endif; ?>

</div>

</body>
</html>
