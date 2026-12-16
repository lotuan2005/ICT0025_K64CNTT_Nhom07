
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Admin và Nhân viên đều được xuất dữ liệu hàng hóa
yeuCauVaiTro(['admin', 'nhanvien']);

$tuKhoa = trim($_GET['tuKhoa'] ?? '');

$sql = "
    SELECT
        h.maHang,
        h.tenHang,
        l.tenLoai,
        h.donViTinh,
        h.donGia,
        h.soLuong,
        h.mucTonToiThieu,
        h.trangThai
    FROM hanghoa h
    INNER JOIN loaihang l ON h.maLoai = l.maLoai
    WHERE h.tenHang LIKE :tuKhoa
       OR l.tenLoai LIKE :tuKhoa
       OR h.maHang LIKE :tuKhoa
    ORDER BY h.maHang DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'tuKhoa' => "%$tuKhoa%"
]);

$danhSach = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ngăn dữ liệu văn bản bị hiểu thành công thức trong Excel
function xuLyDuLieuCSV($giaTri) {
    $giaTri = (string)$giaTri;

    if (preg_match('/^[\s]*[=+\-@]/u', $giaTri)) {
        return "'" . $giaTri;
    }

    return $giaTri;
}

// Thiết lập tải file CSV
$tenFile = 'danh_sach_hang_hoa_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $tenFile . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Mở luồng xuất dữ liệu
$output = fopen('php://output', 'w');

// BOM giúp Excel nhận diện UTF-8
fwrite($output, "\xEF\xBB\xBF");

// Tiêu đề các cột
fputcsv($output, [
    'Mã hàng',
    'Tên hàng',
    'Loại hàng',
    'Đơn vị tính',
    'Đơn giá',
    'Số lượng tồn',
    'Mức tồn tối thiểu',
    'Trạng thái'
]);

// Xuất dữ liệu
foreach ($danhSach as $hang) {
    fputcsv($output, [
        xuLyDuLieuCSV($hang['maHang']),
        xuLyDuLieuCSV($hang['tenHang']),
        xuLyDuLieuCSV($hang['tenLoai']),
        xuLyDuLieuCSV($hang['donViTinh']),
        $hang['donGia'],
        $hang['soLuong'],
        $hang['mucTonToiThieu'],
        ((int)$hang['trangThai'] === 1)
            ? 'Đang kinh doanh'
            : 'Ngừng kinh doanh'
    ]);
}

fclose($output);
exit;
