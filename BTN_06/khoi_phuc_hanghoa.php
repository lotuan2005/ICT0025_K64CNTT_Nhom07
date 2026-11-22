
<?php
// Ket noi co so du lieu
require_once 'ket_noi.php';

// Chi xu ly khi nguoi dung gui form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: thung_rac.php');
    exit;
}

// Lay ma hang hoa
$mahang = filter_input(INPUT_POST, 'mahang', FILTER_VALIDATE_INT);

if (!$mahang || $mahang <= 0) {
    header('Location: thung_rac.php?thongbao=ma_khong_hop_le');
    exit;
}

try {
    // Chuyen trang thai tu da xoa ve dang hoat dong
    $sql = "UPDATE hanghoa
            SET trangthai = 1
            WHERE mahang = :mahang AND trangthai = 0";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'mahang' => $mahang
    ]);

    if ($stmt->rowCount() > 0) {
        header('Location: thung_rac.php?thongbao=khoi_phuc_thanh_cong');
    } else {
        header('Location: thung_rac.php?thongbao=khong_tim_thay');
    }
    exit;

} catch (PDOException $e) {
    die("Loi khi khoi phuc hang hoa: " . $e->getMessage());
}
?>
