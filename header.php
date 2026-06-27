<?php
// BẮT BUỘC: Phải có session_start() ở đầu file để đọc được dữ liệu đăng nhập
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <header>
        <div class="logo">
            <a href="trangchu.php">
                <img src="images/NSX.png" alt="Logo">
            </a>
        </div>
        <nav class="main-nav">
            <div class="navigation">
                <a href="trangchu.php">Trang Chủ</a>
                <a href="sanpham.php">Sản phẩm</a>
                <a href="nhavuon.php">Nông dân</a>
                <a href="#">Giới thiệu</a>
            </div>
        </nav>

        <div class="auth-buttons">
            <?php if (isset($_SESSION['tennguoidung'])): ?>
                <div class="user-info" style="display: flex; align-items: center; gap: 15px;">
                    <span class="welcome-text">
                        <i class="fa-solid fa-circle-user"></i> Xin chào, <strong><?php echo htmlspecialchars($_SESSION['tennguoidung']); ?></strong>
                    </span>
                    <a href="dangxuat.php" class="btn-logout" style="color: #ff4d4d; text-decoration: none;">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </div>
            <?php else: ?>
                <a href="dangnhap.php" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i> Đăng Nhập
                </a>
                <a href="dangky.php" class="btn-register">
                    <i class="fa-solid fa-user-plus"></i> Đăng Ký
                </a>
            <?php endif; ?>
        </div>
    </header>
</body>
</html>