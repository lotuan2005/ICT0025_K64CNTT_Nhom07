
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Admin và Nhân viên đều được tìm kiếm hàng hóa
yeuCauVaiTro(['admin', 'nhanvien']);

// Chỉ chấp nhận POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'thanhCong' => false,
        'thongBao' => 'Phương thức không được hỗ trợ!'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

header('Content-Type: application/json; charset=UTF-8');

function e($giaTri) {
    return htmlspecialchars((string)$giaTri, ENT_QUOTES, 'UTF-8');
}

try {
    $tuKhoa = $_POST['tuKhoa'] ?? '';

    if (!is_string($tuKhoa)) {
        throw new Exception('Từ khóa tìm kiếm không hợp lệ!');
    }

    $tuKhoa = trim($tuKhoa);

    $sql = "SELECT h.*, l.tenLoai
            FROM hanghoa h
            INNER JOIN loaihang l ON h.maLoai = l.maLoai
            WHERE h.tenHang LIKE :tuKhoa
               OR l.tenLoai LIKE :tuKhoa
               OR h.maHang LIKE :tuKhoa
            ORDER BY h.maHang DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        'tuKhoa' => "%$tuKhoa%"
    ]);

    $danhSach = $stmt->fetchAll();

    $laAdmin = ($_SESSION['vai_tro'] ?? '') === 'admin';

    ob_start();

    if (count($danhSach) > 0):
        foreach ($danhSach as $hang):
?>
            <tr>
                <td><?= e($hang['maHang']) ?></td>

                <td>
                    <?php if (!empty($hang['hinhAnh'])): ?>
                        <img
                            src="../<?= e(ltrim($hang['hinhAnh'], '/')) ?>"
                            alt="<?= e($hang['tenHang']) ?>"
                            style="
                                width: 65px;
                                height: 65px;
                                object-fit: cover;
                                border-radius: 8px;
                                border: 1px solid #ddd;
                            "
                        >
                    <?php else: ?>
                        <div style="
                            width: 65px;
                            height: 65px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            background: #f1f3f5;
                            border-radius: 8px;
                            color: #888;
                            font-size: 11px;
                            text-align: center;
                        ">
                            Chưa có ảnh
                        </div>
                    <?php endif; ?>
                </td>

                <td><?= e($hang['tenHang']) ?></td>
                <td><?= e($hang['tenLoai']) ?></td>
                <td><?= e($hang['donViTinh']) ?></td>
                <td><?= number_format($hang['donGia'], 0, ',', '.') ?> đ</td>
                <td><?= e($hang['soLuong']) ?></td>

                <td>
                    <?php if ($laAdmin): ?>
                        <a
                            href="sua.php?id=<?= urlencode($hang['maHang']) ?>"
                            class="nut nut-sua"
                        >
                            Sửa
                        </a>

                        <form
                            action="xoa.php"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa hàng hóa này?');"
                        >
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(taoCsrfToken()) ?>"
                            >

                            <input
                                type="hidden"
                                name="maHang"
                                value="<?= e($hang['maHang']) ?>"
                            >

                            <button type="submit" class="nut-xoa">
                                Xóa
                            </button>
                        </form>
                    <?php else: ?>
                        <span>Chỉ xem</span>
                    <?php endif; ?>
                </td>
            </tr>
<?php
        endforeach;
    else:
?>
        <tr>
            <td colspan="8" style="text-align:center">
                Không tìm thấy hàng hóa nào.
            </td>
        </tr>
<?php
    endif;

    $html = ob_get_clean();

    echo json_encode([
        'thanhCong' => true,
        'html' => $html
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Lỗi tìm kiếm AJAX hàng hóa: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'thanhCong' => false,
        'thongBao' => 'Không thể tìm kiếm hàng hóa. Vui lòng thử lại!'
    ], JSON_UNESCAPED_UNICODE);
}
