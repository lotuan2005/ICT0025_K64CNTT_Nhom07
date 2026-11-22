
<?php
// Ket noi co so du lieu
require_once 'ket_noi.php';

// Chi xu ly khi nguoi dung gui form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: danh_sach.php');
    exit;
}

// Lay ma hang hoa
$mahang = filter_input(INPUT_POST, 'mahang', FILTER_VALIDATE_INT);

if (!$mahang || $mahang <= 0) {
    header('Location: danh_sach.php?thongbao=ma_khong_hop_le');
    exit;
}

try {
    // Chuyen trang thai hang hoa sang da xoa
    $sql = "UPDATE hanghoa
            SET trangthai = 0
            WHERE mahang = :mahang AND trangthai = 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'mahang' => $mahang
    ]);

    if ($stmt->rowCount() > 0) {
        header('Location: danh_sach.php?thongbao=xoa_thanh_cong');
    } else {
        header('Location: danh_sach.php?thongbao=khong_tim_thay');
    }
    exit;

} catch (PDOException $e) {
    die("Loi khi xoa hang hoa: " . $e->getMessage());
}
?>
