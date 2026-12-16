
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được quản lý tài khoản
yeuCauVaiTro(['admin']);

$tieuDe = 'Quản lý tài khoản';

// Lấy danh sách tài khoản
$sql = "SELECT maTK, tenDangNhap, hoTen, vaiTro
        FROM taikhoan
        ORDER BY maTK ASC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$danhSach = $stmt->fetchAll();

// Tạo CSRF Token
$csrfToken = taoCsrfToken();

require_once '../includes/header.php';
?>

<?php if (!empty($_SESSION['thong_bao_tk'])): ?>
    <div class="thong-bao">
        <?= htmlspecialchars($_SESSION['thong_bao_tk'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['thong_bao_tk']); ?>
<?php endif; ?>

<div class="dau-trang">
    <h3>Danh sách tài khoản</h3>

    <a href="them.php" class="nut nut-them">
        <i class="fa-solid fa-user-plus"></i>
        Thêm tài khoản
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>Mã tài khoản</th>
            <th>Tên đăng nhập</th>
            <th>Họ và tên</th>
            <th>Vai trò</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($danhSach) > 0): ?>

            <?php foreach ($danhSach as $taiKhoan): ?>
                <tr>
                    <td><?= (int)$taiKhoan['maTK'] ?></td>

                    <td>
                        <?= htmlspecialchars($taiKhoan['tenDangNhap'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($taiKhoan['hoTen'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php if ($taiKhoan['vaiTro'] === 'admin'): ?>
                            <span class="nhan-vai-tro admin">
                                Quản trị viên
                            </span>
                        <?php else: ?>
                            <span class="nhan-vai-tro nhan-vien">
                                Nhân viên
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a
                            href="sua.php?id=<?= (int)$taiKhoan['maTK'] ?>"
                            class="nut nut-sua"
                        >
                            <i class="fa-solid fa-pen"></i>
                            Sửa
                        </a>

                        <?php if ((int)$taiKhoan['maTK'] !== (int)$_SESSION['user_id']): ?>

                            <form
                                method="POST"
                                action="xoa.php"
                                style="display:inline"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?');"
                            >
                                <input
                                    type="hidden"
                                    name="maTK"
                                    value="<?= (int)$taiKhoan['maTK'] ?>"
                                >

                                <!-- CSRF Token -->
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <button type="submit" class="nut nut-xoa">
                                    <i class="fa-solid fa-trash"></i>
                                    Xóa
                                </button>
                            </form>

                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" style="text-align:center">
                    Chưa có tài khoản nào.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
