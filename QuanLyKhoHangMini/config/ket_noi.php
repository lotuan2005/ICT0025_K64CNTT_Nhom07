
<?php
// Xác định môi trường chạy website
$tenMien = $_SERVER['HTTP_HOST'] ?? 'localhost';

$laLocal = in_array($tenMien, [
    'localhost',
    '127.0.0.1'
]);

if ($laLocal) {
    // Cấu hình XAMPP
    $host = 'localhost';
    $dbname = 'quanlykho_mini';
    $username = 'root';
    $password = '';
} else {
    // Cấu hình InfinityFree
    $host = 'sql208.infinityfree.com';
    $dbname = 'if0_43701766_quanlykho_mini';
    $username = 'if0_43701766';
    $password = '0396820500tuan';
}

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $conn->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    if ($laLocal) {
        die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
    }

    error_log($e->getMessage());
    die("Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.");
}
?>
