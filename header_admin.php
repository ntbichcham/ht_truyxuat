<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTX NÔNG NGHIỆP XÃ PHONG ĐIỀN - Bảng Điều Khiển</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        body {
            background-color: #eef2f5;
            padding: 20px;
            color: #333;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            padding-bottom: 25px;
        }

        /* Top Navbar */
        .navbar {
            background-color: #006643;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 24px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Định dạng lại khu vực logo chứa ảnh */
        .logo img {
            height: 40px; /* Bạn có thể tăng giảm chiều cao logo tùy ý */
            display: block;
            object-fit: contain;
        }

        .brand-info h1 {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-info p {
            font-size: 11px;
            opacity: 0.8;
            margin-top: 2px;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
            font-size: 13px;
        }

        .nav-item {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-item.active, .nav-item:hover {
            color: #fff;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .user-role {
            font-size: 10px;
            opacity: 0.7;
        }

        .avatar {
            width: 35px;
            height: 35px;
            background-color: #00a65a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 2px solid rgba(255,255,255,0.2);
            color: #fff;
        }
        /* Nút đăng xuất bên trong menu */
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            color: #d32f2f;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .dropdown-item:hover {
            background-color: #ffebee;
        }

        /* Hiệu ứng kích hoạt khi Rê chuột (Hover) */
        .user-profile-wrapper:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-profile-wrapper:hover .avatar {
            border-color: #fff;
            box-shadow: 0 0 8px rgba(255,255,255,0.5);
        }

        /* 1. Thiết lập vùng chứa để bắt sự kiện hover */
.user-profile-wrapper {
    position: relative; /* Quan trọng: Để định vị menu con ăn theo vùng này */
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 10px 0; /* Tạo khoảng đệm an toàn để khi di chuột xuống menu không bị mất */
}

/* 2. KHỐI MENU ĐĂNG XUẤT - MẶC ĐỊNH ẨN HOÀN TOÀN */
.dropdown-menu {
    position: absolute;
    top: 100%; /* Hiển thị ngay sát phía dưới cùng của avatar */
    right: 0;
    background-color: #ffffff;
    min-width: 140px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-radius: 8px;
    overflow: hidden;
    z-index: 999;
    
    /* Lệnh ẩn nút đăng xuất */
    opacity: 0;
    visibility: hidden;
    
    /* Hiệu ứng trượt nhẹ khi xuất hiện (tùy chọn giúp mượt hơn) */
    transform: translateY(10px);
    transition: all 0.2s ease-in-out;
}


    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <header class="navbar">
            <div class="nav-left">
                <div class="logo">
                    <a href="trangchu.php">
                        <img src="images/NSX.png" alt="Logo">
                    </a>
                </div>
                <div class="brand-info">
                    <h1>HTX NÔNG NGHIỆP XÃ PHONG ĐIỀN</h1>
                    <p>HỆ THỐNG TRUY XUẤT NGUỒN GỐC ĐIỆN TỬ</p>
                </div>
            </div>
            
            <nav class="nav-menu">
                <a href="admin.php" class="nav-item active">Bảng Điều Khiển</a>
                <a href="lohang.php" class="nav-item">Lô Hàng</a>
                <a href="#" class="nav-item">Hộ Thành Viên</a>
                <a href="#" class="nav-item">Báo Cáo</a>
            </nav>

            <div class="nav-right">
    <div class="user-profile-wrapper">
        
        <div class="user-info">
            <div class="user-name"><?php echo htmlspecialchars($adminName ?? 'Admin'); ?></div>
            <div class="user-role"><?php echo htmlspecialchars($role ?? 'Quản trị viên'); ?></div>
        </div>
        
        <div class="avatar">
            <?php echo mb_substr(htmlspecialchars($adminName ?? 'A'), 0, 1); ?>
        </div>

        <div class="dropdown-menu">
            <a href="dangnhap.php" class="dropdown-item">
                <i class="fa-solid fa-right-from-bracket"></i>
                Đăng xuất
            </a>
        </div>

    </div>
</div>
        </header>

        </div> </body>
</html>