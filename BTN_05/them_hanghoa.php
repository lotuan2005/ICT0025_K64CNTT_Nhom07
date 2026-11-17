
<?php
// Ket noi co so du lieu
require_once 'ket_noi.php';

// Khoi tao thong bao
$thongBao = "";
$loi = "";

// Khoi tao gia tri mac dinh
$tenhang = "";
$maloai = "";
$dongia = "";
$soluong = "";

// Lay danh sach loai hang
$sqlLoai = "SELECT maloai, tenloai FROM loaihang ORDER BY tenloai";
$stmtLoai = $pdo->prepare($sqlLoai);
$stmtLoai->execute();
$dsLoaiHang = $stmtLoai->fetchAll(PDO::FETCH_ASSOC);

// Kiem tra khi nguoi dung gui bieu mau
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Nhan du lieu tu bieu mau
    $tenhang = trim($_POST["tenhang"] ?? "");
    $maloai = $_POST["maloai"] ?? "";
    $dongia = trim($_POST["dongia"] ?? "");
    $soluong = trim($_POST["soluong"] ?? "");

    // Kiem tra thong tin bat buoc
    if ($tenhang == "" || $maloai == "" || $dongia == "" || $soluong == "") {

        $loi = "Vui long nhap day du thong tin hang hoa!";

    } elseif (mb_strlen($tenhang, "UTF-8") > 150) {

        $loi = "Ten hang hoa khong duoc vuot qua 150 ky tu!";

    } elseif (!is_numeric($dongia) || $dongia < 0) {

        $loi = "Don gia phai la so va khong duoc nho hon 0!";

    } elseif ((float)$dongia > 9999999999.99) {

        $loi = "Don gia vuot qua gioi han cho phep!";

    } elseif (!ctype_digit($soluong)) {

        $loi = "So luong phai la so nguyen khong am!";

    } elseif ((float)$soluong > 2147483647) {

        $loi = "So luong vuot qua gioi han cho phep!";

    } else {

        // Kiem tra ma loai hang co ton tai
        $maLoaiHopLe = false;

        foreach ($dsLoaiHang as $loai) {
            if ((string)$loai["maloai"] === (string)$maloai) {
                $maLoaiHopLe = true;
                break;
            }
        }

        if (!$maLoaiHopLe) {

            $loi = "Loai hang khong hop le!";

        } else {

            // Gan gia tri mac dinh
            $donvitinh = "Cái";
            $muctontoithieu = 0;

            // Cau lenh them hang hoa
            $sql = "INSERT INTO hanghoa
                    (tenhang, maloai, donvitinh, dongia, soluong, muctontoithieu)
                    VALUES
                    (:tenhang, :maloai, :donvitinh, :dongia, :soluong, :muctontoithieu)";

            // Su dung Prepared Statement
            $stmt = $pdo->prepare($sql);

            // Gan gia tri vao cac tham so
            $stmt->bindValue(":tenhang", $tenhang);
            $stmt->bindValue(":maloai", (int)$maloai, PDO::PARAM_INT);
            $stmt->bindValue(":donvitinh", $donvitinh);
            $stmt->bindValue(":dongia", $dongia);
            $stmt->bindValue(":soluong", (int)$soluong, PDO::PARAM_INT);
            $stmt->bindValue(":muctontoithieu", $muctontoithieu, PDO::PARAM_INT);

            // Thuc hien them du lieu
            try {
                $stmt->execute();

                $thongBao = "Them hang hoa thanh cong!";

                // Xoa du lieu cu tren bieu mau
                $tenhang = "";
                $maloai = "";
                $dongia = "";
                $soluong = "";

            } catch (PDOException $e) {
                $loi = "Them hang hoa that bai!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm hàng hóa</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>THÊM HÀNG HÓA</h2>

    <!-- Hien thi thong bao -->
    <?php if ($thongBao != "") { ?>
        <p class="thong-bao thanh-cong">
            <?php echo htmlspecialchars($thongBao); ?>
        </p>
    <?php } ?>

    <?php if ($loi != "") { ?>
        <p class="thong-bao loi">
            <?php echo htmlspecialchars($loi); ?>
        </p>
    <?php } ?>

    <!-- Bieu mau them hang hoa -->
    <form method="POST" action="" class="form-hanghoa">

        <label>Tên hàng hóa:</label>
        <input type="text"
               name="tenhang"
               value="<?php echo htmlspecialchars($tenhang); ?>"
               maxlength="150"
               required>

        <label>Loại hàng:</label>
        <select name="maloai" required>
            <option value="">-- Chọn loại hàng --</option>

            <?php foreach ($dsLoaiHang as $loai) { ?>
                <option value="<?php echo htmlspecialchars((string)$loai["maloai"]); ?>"
                    <?php
                    if ($maloai == $loai["maloai"]) {
                        echo "selected";
                    }
                    ?>>
                    <?php echo htmlspecialchars($loai["tenloai"]); ?>
                </option>
            <?php } ?>
        </select>

        <label>Đơn giá:</label>
        <input type="number"
               name="dongia"
               min="0"
               max="9999999999.99"
               step="0.01"
               value="<?php echo htmlspecialchars($dongia); ?>"
               required>

        <label>Số lượng:</label>
        <input type="number"
               name="soluong"
               min="0"
               step="1"
               value="<?php echo htmlspecialchars($soluong); ?>"
               required>

        <button type="submit" name="them">
            Thêm hàng hóa
        </button>

    </form>

    <p><a href="index.php">Quay lại trang chủ</a></p>
    <p><a href="danh_sach.php">Xem danh sách hàng hóa</a></p>

</div>

</body>
</html>
