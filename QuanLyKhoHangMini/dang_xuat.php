
<?php

require_once 'includes/auth.php';

// Chỉ chấp nhận yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức yêu cầu không hợp lệ!');
}

// Kiểm tra CSRF Token
kiemTraCsrfToken();

// Xác định đường dẫn gốc
$tenMien = $_SERVER['HTTP_HOST'] ?? 'localhost';

$duongDanGoc = in_array($tenMien, ['localhost', '127.0.0.1'])
    ? '/BAI_TAP_LON'
    : '';

// Xóa toàn bộ dữ liệu Session
$_SESSION = [];

// Xóa Cookie Session trên trình duyệt
if (ini_get('session.use_cookies')) {
    $thamSoCookie = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $thamSoCookie['path'],
        $thamSoCookie['domain'],
        $thamSoCookie['secure'],
        $thamSoCookie['httponly']
    );
}

// Hủy Session
session_destroy();

// Quay lại trang đăng nhập
header('Location: ' . $duongDanGoc . '/dang_nhap.php');
exit;

?>
