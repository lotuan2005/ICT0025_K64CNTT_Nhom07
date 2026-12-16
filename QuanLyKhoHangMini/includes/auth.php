
<?php

// Cấu hình Session an toàn
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Xác định đường dẫn gốc của dự án
function layDuongDanGoc() {
    $tenMien = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return in_array($tenMien, ['localhost', '127.0.0.1'])
        ? '/BAI_TAP_LON'
        : '';
}

// Kiểm tra đăng nhập
function yeuCauDangNhap() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . layDuongDanGoc() . '/dang_nhap.php');
        exit;
    }
}

// Kiểm tra quyền truy cập
function yeuCauVaiTro($vaiTroChoPhep) {
    yeuCauDangNhap();

    if (!in_array($_SESSION['vai_tro'] ?? '', $vaiTroChoPhep, true)) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập chức năng này!');
    }
}

// Tạo CSRF Token
function taoCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Kiểm tra CSRF Token
function kiemTraCsrfToken() {
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ hoặc CSRF Token không đúng!');
    }
}

?>
