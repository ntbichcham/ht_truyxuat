<?php
session_start();
$host     = 'localhost';
$dbname   = 'ht_truyxuat'; 
$username = 'root';
$password = '';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 1. Lấy dữ liệu tài khoản hệ thống từ Form
        $user = trim($_POST['username']);
        $pass = trim($_POST['password']);
        $confirm_pass = trim($_POST['confirm_password']);

        // 2. ĐÃ SỬA: Lấy dữ liệu thông tin nhà vườn đồng bộ với Form HTML
        $ten_chu_vuon  = trim($_POST['nv_ho_ten_chu']);
        $so_dien_thoai = trim($_POST['nv_sdt']);
        $dia_chi       = trim($_POST['nv_dia_chi_nha']);
        $email         = trim($_POST['nv_email']); // Lấy thêm email

        if (empty($user) || empty($pass) || empty($ten_chu_vuon)) {
            $error = 'Vui lòng điền đầy đủ các thông tin bắt buộc!';
        } elseif ($pass !== $confirm_pass) {
            $error = 'Mật khẩu nhập lại không trùng khớp!';
        } else {
            // Kiểm tra xem tên đăng nhập đã bị trùng chưa
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tai_khoan WHERE tennguoidung = ?");
            $stmt->execute([$user]);
            
            if ($stmt->fetchColumn() > 0) {
                $error = 'Tài khoản này đã tồn tại trên hệ thống!';
            } else {
                // KÍCH HOẠT TRANSACTION
                $pdo->beginTransaction();

                // Mã hóa mật khẩu bảo mật
                $hashed_password = password_hash($pass, PASSWORD_BCRYPT);
                
                // HÀNH ĐỘNG 1: Thêm vào bảng `tai_khoan`
                $insertUser = $pdo->prepare("INSERT INTO tai_khoan (tennguoidung, matkhau, vaitro) VALUES (?, ?, 'nhavuon')");
                $insertUser->execute([$user, $hashed_password]);

                // Lấy ra ID của tài khoản vừa mới được tạo
                $last_inserted_id = $pdo->lastInsertId();

                // HÀNH ĐỘNG 2: ĐÃ SỬA - Chèn dữ liệu vào bảng `chu_nha_vuon` khớp 100% cột CSDL của bạn
                $insertNhaVuon = $pdo->prepare("INSERT INTO chu_nha_vuon (id_taikhoan, nv_ho_ten_chu, nv_dia_chi_nha, nv_email, nv_sdt) VALUES (?, ?, ?, ?, ?)");
                $insertNhaVuon->execute([$last_inserted_id, $ten_chu_vuon, $dia_chi, $email, $so_dien_thoai]);

                // Hoàn tất lưu dữ liệu
                $pdo->commit();

                $success = 'Đăng ký tài khoản Chủ nhà vườn thành công! <a href="dangnhap.php">Đăng nhập ngay</a>';
            }
        }
    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = "Lỗi hệ thống: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký Chủ Nhà Vườn</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="dangky.css">
</head>
<body>

    <div class="auth-container" style="max-width: 500px; margin: 30px auto; padding: 20px;">
        <h2 class="auth-title">ĐĂNG KÝ CHỦ NHÀ VƯỜN</h2>
        
        <?php if(!empty($error)): ?>
            <div class="auth-msg msg-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(!empty($success)): ?>
            <div class="auth-msg msg-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="dangky.php" method="POST">
            <h3 style="font-size: 16px; color: #2e7d32; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 20px;">Thông tin tài khoản</h3>
            <div class="form-group">
                <label>Tên đăng nhập *</label>
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" class="form-control" placeholder="Nhập tên tài khoản..." required>
            </div>
            
            <div class="form-group">
                <label>Mật khẩu *</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu *</label>
                <i class="fa-solid fa-shield-halved"></i>
                <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu..." required>
            </div>

            <h3 style="font-size: 16px; color: #2e7d32; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 20px;">Thông tin Nhà Vườn</h3>
            <div class="form-group">
                <label>Họ tên chủ vườn *</label>
                <i class="fa-solid fa-id-card"></i>
                <input type="text" name="nv_ho_ten_chu" class="form-control" placeholder="Ví dụ: Nguyễn Văn A" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="nv_sdt" class="form-control" placeholder="Nhập số điện thoại...">
            </div>

            <div class="form-group">
                <label>Email nhà vườn</label>
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="nv_email" class="form-control" placeholder="Nhập email...">
            </div>

            <div class="form-group">
                <label>Địa chỉ nhà vườn</label>
                <i class="fa-solid fa-location-dot"></i>
                <input type="text" name="nv_dia_chi_nha" class="form-control" placeholder="Địa chỉ chi tiết...">
            </div>

            <button type="submit" class="btn-auth" style="margin-top: 20px; width: 100%;">ĐĂNG KÝ</button>
        </form>

        <div class="auth-footer" style="margin-top: 15px; text-align: center;">
            Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a>
        </div>
    </div>

</body>
</html>