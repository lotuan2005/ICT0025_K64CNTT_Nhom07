
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Admin và Nhân viên đều được xem hàng hóa
yeuCauVaiTro(['admin', 'nhanvien']);

$tieuDe = 'Quản lý hàng hóa';

$vaiTro = $_SESSION['vai_tro'] ?? '';
$laAdmin = ($vaiTro === 'admin');

$tuKhoa = trim($_GET['tuKhoa'] ?? '');

$sql = "SELECT h.*, l.tenLoai
        FROM hanghoa h
        INNER JOIN loaihang l ON h.maLoai = l.maLoai
        WHERE h.tenHang LIKE :tuKhoa1
           OR l.tenLoai LIKE :tuKhoa2
           OR h.maHang LIKE :tuKhoa3
        ORDER BY h.maHang DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'tuKhoa1' => "%$tuKhoa%",
    'tuKhoa2' => "%$tuKhoa%",
    'tuKhoa3' => "%$tuKhoa%"
]);

$danhSach = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Danh sách hàng hóa</h3>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">

        <!-- Xuất CSV: Admin và Nhân viên -->
        <a href="xuat_csv.php?tuKhoa=<?= urlencode($tuKhoa) ?>"
           class="nut">
            <i class="fa-solid fa-file-export"></i>
            Xuất CSV
        </a>

        <?php if ($laAdmin): ?>

            <!-- Nhập CSV: Chỉ Admin -->
            <a href="nhap_csv.php" class="nut">
                <i class="fa-solid fa-file-import"></i>
                Nhập CSV
            </a>

            <!-- Thêm hàng hóa: Chỉ Admin -->
            <a href="them.php" class="nut">
                <i class="fa-solid fa-plus"></i>
                Thêm hàng hóa
            </a>

        <?php endif; ?>

    </div>
</div>

<form method="GET" class="form-tim-kiem" id="formTimKiem">
    <input
        type="text"
        name="tuKhoa"
        id="tuKhoa"
        placeholder="Tìm theo mã hàng, tên hàng hoặc loại hàng..."
        value="<?= htmlspecialchars($tuKhoa, ENT_QUOTES, 'UTF-8') ?>"
        autocomplete="off"
    >

    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
        Tìm kiếm
    </button>
</form>

<p id="thongBaoTimKiem"
   role="status"
   aria-live="polite"
   style="margin: 8px 0; display:none;">
</p>

<table>
    <thead>
        <tr>
            <th>Mã hàng</th>
            <th>Hình ảnh</th>
            <th>Tên hàng</th>
            <th>Loại hàng</th>
            <th>Đơn vị tính</th>
            <th>Đơn giá</th>
            <th>Số lượng</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody id="danhSachHangHoa">
        <?php if (count($danhSach) > 0): ?>

            <?php foreach ($danhSach as $hang): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($hang['maHang'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php if (!empty($hang['hinhAnh'])): ?>

                            <img
                                src="../<?= htmlspecialchars(ltrim($hang['hinhAnh'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($hang['tenHang'], ENT_QUOTES, 'UTF-8') ?>"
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

                    <td>
                        <?= htmlspecialchars($hang['tenHang'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($hang['tenLoai'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($hang['donViTinh'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= number_format($hang['donGia'], 0, ',', '.') ?> đ
                    </td>

                    <td>
                        <?= htmlspecialchars($hang['soLuong'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php if ($laAdmin): ?>

                            <a href="sua.php?id=<?= urlencode($hang['maHang']) ?>"
                               class="nut nut-sua">
                                Sửa
                            </a>

                            <form action="xoa.php"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa hàng hóa này?');">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= htmlspecialchars(taoCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                                <input type="hidden"
                                       name="maHang"
                                       value="<?= htmlspecialchars($hang['maHang'], ENT_QUOTES, 'UTF-8') ?>">

                                <button type="submit" class="nut-xoa">
                                    Xóa
                                </button>
                            </form>

                        <?php else: ?>

                            <span>Chỉ xem</span>

                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8" style="text-align:center">
                    Không tìm thấy hàng hóa nào.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formTimKiem');
    const input = document.getElementById('tuKhoa');
    const tbody = document.getElementById('danhSachHangHoa');
    const thongBao = document.getElementById('thongBaoTimKiem');

    let boDem = null;
    let yeuCauDangChay = null;

    async function timKiemAjax() {
        // Hủy yêu cầu cũ nếu người dùng tiếp tục nhập
        if (yeuCauDangChay) {
            yeuCauDangChay.abort();
        }

        yeuCauDangChay = new AbortController();

        const duLieu = new FormData();
        duLieu.append('tuKhoa', input.value.trim());

        thongBao.style.display = 'block';
        thongBao.textContent = 'Đang tìm kiếm...';

        try {
            const response = await fetch('tim_kiem_ajax.php', {
                method: 'POST',
                body: duLieu,
                signal: yeuCauDangChay.signal
            });

            const ketQua = await response.json();

            if (!response.ok || !ketQua.thanhCong) {
                throw new Error(
                    ketQua.thongBao || 'Không thể tìm kiếm hàng hóa!'
                );
            }

            // Cập nhật danh sách mà không tải lại trang
            tbody.innerHTML = ketQua.html;

            thongBao.style.display = 'none';

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            thongBao.style.display = 'block';
            thongBao.textContent =
                error.message || 'Đã xảy ra lỗi khi tìm kiếm!';
        }
    }

    // Tìm kiếm khi người dùng nhập từ khóa
    input.addEventListener('input', function () {
        clearTimeout(boDem);

        boDem = setTimeout(function () {
            timKiemAjax();
        }, 300);
    });

    // Ngăn tải lại trang khi nhấn nút Tìm kiếm
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        clearTimeout(boDem);
        timKiemAjax();
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
