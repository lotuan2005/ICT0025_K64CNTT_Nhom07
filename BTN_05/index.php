<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý kho hàng mini</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263445;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: linear-gradient(135deg, #1769aa, #2446a8);
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        header p {
            font-size: 15px;
            line-height: 1.6;
        }

        main {
            width: min(900px, 92%);
            margin: 45px auto;
            flex: 1;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #1d4f91;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.7;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .menu a {
            display: block;
            background: white;
            border-radius: 12px;
            padding: 28px 22px;
            text-align: center;
            text-decoration: none;
            color: #263445;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(15, 45, 80, 0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .menu a:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(15, 45, 80, 0.13);
        }

        .menu .icon {
            font-size: 35px;
            margin-bottom: 14px;
        }

        .menu h3 {
            color: #1d4f91;
            margin-bottom: 9px;
        }

        .menu p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        footer {
            background: #e8eef6;
            color: #64748b;
            text-align: center;
            padding: 17px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 23px;
            }

            main {
                margin: 30px auto;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>QUẢN LÝ KHO HÀNG MINI</h1>
        <p>Hệ thống hỗ trợ quản lý hàng hóa trong kho một cách đơn giản và thuận tiện</p>
    </header>

    <main>
        <section class="welcome">
            <h2>Trang chủ</h2>
            <p>Chào mừng bạn đến với hệ thống Quản lý kho hàng mini.<br>
               Vui lòng chọn chức năng muốn sử dụng bên dưới.</p>
        </section>

        <section class="menu">
            <a href="them_hanghoa.php">
                <div class="icon">📦</div>
                <h3>Thêm hàng hóa</h3>
                <p>Nhập thông tin hàng hóa mới vào hệ thống kho.</p>
            </a>

            <a href="danh_sach.php">
                <div class="icon">📋</div>
                <h3>Danh sách hàng hóa</h3>
                <p>Xem danh sách các mặt hàng hiện có trong kho.</p>
            </a>
        </section>
    </main>

    <footer>
        Nhóm 7 - Bài tập BTN_05
    </footer>

</body>
</html>
