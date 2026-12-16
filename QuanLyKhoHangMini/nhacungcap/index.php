
<?php
require_once '../includes/auth.php';
require_once '../config/ket_noi.php';

// Chỉ Admin được quản lý nhà cung cấp
yeuCauVaiTro(['admin']);

$tieuDe = 'Quản lý nhà cung cấp';
$tuKhoa = trim($_GET['tuKhoa'] ?? '');

// Tìm kiếm nhà cung cấp
$sql = "SELECT * FROM nhacungcap
        WHERE tenNCC LIKE :tenNCC
           OR sdt LIKE :sdt
           OR email LIKE :email
           OR diaChi LIKE :diaChi
        ORDER BY maNCC DESC";

$stmt = $conn->prepare($sql);
$tuKhoaTim = "%$tuKhoa%";

$stmt->execute([
    'tenNCC' => $tuKhoaTim,
    'sdt' => $tuKhoaTim,
    'email' => $tuKhoaTim,
    'diaChi' => $tuKhoaTim
]);

$danhSach = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tạo CSRF Token
$csrfToken = taoCsrfToken();

require_once '../includes/header.php';
?>

<div class="dau-trang">
    <h3>Danh sách nhà cung cấp</h3>

    <a href="them.php" class="nut">
        <i class="fa-solid fa-plus"></i>
        Thêm nhà cung cấp
    </a>
</div>

<form method="GET" class="form-tim-kiem">
    <input
        type="text"
        name="tuKhoa"
        placeholder="Tìm theo tên, số điện thoại, email hoặc địa chỉ..."
        value="<?= htmlspecialchars($tuKhoa, ENT_QUOTES, 'UTF-8') ?>"
    >

    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
        Tìm kiếm
    </button>
</form>

<table>
    <thead>
        <tr>
            <th>Mã NCC</th>
            <th>Tên nhà cung cấp</th>
            <th>Số điện thoại</th>
            <th>Email</th>
            <th>Địa chỉ</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($danhSach) > 0): ?>

            <?php foreach ($danhSach as $ncc): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars(
                            (string)$ncc['maNCC'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <strong>
                            <?= htmlspecialchars(
                                $ncc['tenNCC'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $ncc['sdt'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $ncc['email'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $ncc['diaChi'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <a
                            href="sua.php?id=<?= urlencode($ncc['maNCC']) ?>"
                            class="nut nut-sua"
                        >
                            Sửa
                        </a>

                        <form
                            action="xoa.php"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhà cung cấp này?');"
                        >
                            <input
                                type="hidden"
                                name="maNCC"
                                value="<?= htmlspecialchars(
                                    (string)$ncc['maNCC'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(
                                    $csrfToken,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <button type="submit" class="nut-xoa">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6" class="khong-co-du-lieu">
                    Không tìm thấy nhà cung cấp nào.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
