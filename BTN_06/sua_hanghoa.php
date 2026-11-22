
<?php
require_once 'ket_noi.php';

$thongBao = '';
$loi = '';

// Lay ma hang hoa
$mahang = filter_input(INPUT_GET, 'mahang', FILTER_VALIDATE_INT);

if (!$mahang || $mahang <= 0) {
    die("Ma hang hoa khong hop le!");
}

// Lay thong tin hang hoa dang hoat dong
$sql = "SELECT * FROM hanghoa
        WHERE mahang = :mahang AND trangthai = 1";

$stmt = $pdo->prepare($sql);
$stmt->execute(['mahang' => $mahang]);
$hang = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hang) {
    die("Khong tim thay hang hoa hoac hang hoa da nam trong thung rac!");
}

// Lay danh sach loai hang
$sqlLoai = "SELECT * FROM loaihang ORDER BY maloai ASC";
$stmtLoai = $pdo->prepare($sqlLoai);
$stmtLoai->execute();
$dsLoai = $stmtLoai->fetchAll(PDO::FETCH_ASSOC);

// Xu ly khi gui form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tenhang = trim($_POST['tenhang'] ?? '');
    $maloai = filter_input(INPUT_POST, 'maloai', FILTER_VALIDATE_INT);
    $donvitinh = trim($_POST['donvitinh'] ?? '');
    $dongia = $_POST['dongia'] ?? '';
    $soluong = $_POST['soluong'] ?? '';
    $muctontoithieu = $_POST['muctontoithieu'] ?? '';

    if ($tenhang === '' || $donvitinh === '') {
        $loi = "Vui long nhap day du ten hang va don vi tinh!";
    } elseif (!$maloai || $maloai <= 0) {
        $loi = "Vui long chon loai hang hop le!";
    } elseif (!is_numeric($dongia) || $dongia < 0) {
        $loi = "Don gia phai la so va khong duoc am!";
    } elseif (filter_var($soluong, FILTER_VALIDATE_INT) === false || $soluong < 0) {
        $loi = "So luong phai la so nguyen khong am!";
    } elseif (filter_var($muctontoithieu, FILTER_VALIDATE_INT) === false || $muctontoithieu < 0) {
        $loi = "Muc ton toi thieu phai la so nguyen khong am!";
    } else {
        // Kiem tra loai hang co ton tai
        $kiemTra = $pdo->prepare(
            "SELECT maloai FROM loaihang WHERE maloai = :maloai"
        );
        $kiemTra->execute(['maloai' => $maloai]);

        if (!$kiemTra->fetch()) {
            $loi = "Loai hang khong ton tai!";
        } else {
            // Cap nhat thong tin hang hoa
            $sqlUpdate = "UPDATE hanghoa
                          SET tenhang = :tenhang,
                              maloai = :maloai,
                              donvitinh = :donvitinh,
                              dongia = :dongia,
                              soluong = :soluong,
                              muctontoithieu = :muctontoithieu
                          WHERE mahang = :mahang AND trangthai = 1";

            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute([
                'tenhang' => $tenhang,
                'maloai' => $maloai,
                'donvitinh' => $donvitinh,
                'dongia' => $dongia,
                'soluong' => $soluong,
                'muctontoithieu' => $muctontoithieu,
                'mahang' => $mahang
            ]);

            header('Location: danh_sach.php?thongbao=sua_thanh_cong');
            exit;
        }
    }

    // Cap nhat lai du lieu hien thi neu co loi
    $hang['tenhang'] = $tenhang;
    $hang['maloai'] = $maloai;
    $hang['donvitinh'] = $donvitinh;
    $hang['dongia'] = $dongia;
    $hang['soluong'] = $soluong;
    $hang['muctontoithieu'] = $muctontoithieu;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sua hang hoa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>SUA THONG TIN HANG HOA</h1>

    <?php if ($loi !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($loi) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Ten hang hoa:</label><br>
        <input type="text" name="tenhang"
               value="<?= htmlspecialchars($hang['tenhang']) ?>"
               required><br><br>

        <label>Loai hang:</label><br>
        <select name="maloai" required>
            <option value="">-- Chon loai hang --</option>
            <?php foreach ($dsLoai as $loai): ?>
                <option value="<?= $loai['maloai'] ?>"
                    <?= $hang['maloai'] == $loai['maloai'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($loai['tenloai']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Don vi tinh:</label><br>
        <input type="text" name="donvitinh"
               value="<?= htmlspecialchars($hang['donvitinh']) ?>"
               required><br><br>

        <label>Don gia:</label><br>
        <input type="number" name="dongia" min="0" step="0.01"
               value="<?= htmlspecialchars($hang['dongia']) ?>"
               required><br><br>

        <label>So luong:</label><br>
        <input type="number" name="soluong" min="0"
               value="<?= htmlspecialchars($hang['soluong']) ?>"
               required><br><br>

        <label>Muc ton toi thieu:</label><br>
        <input type="number" name="muctontoithieu" min="0"
               value="<?= htmlspecialchars($hang['muctontoithieu']) ?>"
               required><br><br>

        <button type="submit">Luu thay doi</button>
        <a href="danh_sach.php">Quay lai</a>
    </form>
</div>

</body>
</html>
