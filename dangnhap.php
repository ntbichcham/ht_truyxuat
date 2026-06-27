<?php
// 1. LUÔN LUÔN đặt session_start() ở dòng ĐẦU TIÊN của file
session_start();

$host     = 'localhost';
$dbname   = 'ht_truyxuat'; 
$username = 'root';
$password = '';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $user = trim($_POST['tennguoidung']);
        $pass = trim($_POST['matkhau']);

        if (empty($user) || empty($pass)) {
            $error = 'Vui lòng điền đầy đủ thông tin!';
        } else {
            // Tìm kiếm tài khoản trong CSDL
            $stmt = $pdo->prepare("SELECT * FROM tai_khoan WHERE tennguoidung = ?");
            $stmt->execute([$user]);
            $account = $stmt->fetch(PDO::FETCH_ASSOC);

          if ($account) {
    // 1. Loại bỏ hoàn toàn khoảng trắng ở cả 2 đầu của mật khẩu nhập vào và mật khẩu DB
    $pass_input = trim($pass);
    $pass_db = trim($account['matkhau']);

    // 2. Kiểm tra độ dài thực tế của chuỗi trong DB (Phải bằng 60 mới đúng)
    $db_hash_length = strlen($pass_db);

    if (password_verify($pass_input, $pass_db)) {
        // Nếu đúng mật khẩu, xử lý phân quyền như cũ
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $account['id_taikhoan'];
        $_SESSION['tennguoidung'] = $account['tennguoidung']; 
        $_SESSION['vaitro'] = $account['vaitro'];
        
        if (trim($account['vaitro']) === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: trangchu.php");
        }
        exit;
    } else {
        // BÁO LỖI DEBUG CHI TIẾT
        $error = "Đăng nhập thất bại! Chi tiết kỹ thuật:<br>";
        $error .= "- Mật khẩu bạn nhập: '" . htmlspecialchars($pass_input) . "' (Độ dài: " . strlen($pass_input) . " ký tự)<br>";
        $error .= "- Chuỗi mã hóa trong DB: '" . htmlspecialchars($pass_db) . "' (Độ dài hiện tại: " . $db_hash_length . " ký tự)<br>";
        
        if ($db_hash_length != 60) {
            $error .= "<strong style='color:red;'>=> LỖI: Chuỗi mã hóa trong DB vẫn không đủ 60 ký tự (Độ dài chuẩn là 60). Hãy kiểm tra lại kiểu dữ liệu cột trong MySQL!</strong>";
        } else {
            $error .= "<strong style='color:red;'>=> LỖI: Chuỗi trong DB đã đủ 60 ký tự nhưng hash này KHÔNG PHẢI của mật khẩu bạn vừa nhập.</strong>";
        }
    }
} else {
    $error = "Không tìm thấy tên tài khoản: " . htmlspecialchars($user);
}
        }
    } catch (PDOException $e) {
        $error = "Lỗi hệ thống kết nối: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Hệ Thống</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="dangnhap.css">
</head>
<body>

    <div class="auth-container">
        <h2 class="auth-title">ĐĂNG NHẬP</h2>
        
        <?php if(!empty($error)): ?>
            <div class="auth-msg msg-error" style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; border-left: 5px solid #c62828;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="dangnhap.php" method="POST">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <i class="fa-solid fa-user"></i>
                <input type="text" name="tennguoidung" class="form-control" placeholder="Tên tài khoản của bạn..." required>
            </div>
            
            <div class="form-group">
                <label>Mật khẩu</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="matkhau" class="form-control" placeholder="Mật khẩu của bạn..." required>
            </div>

            <button type="submit" class="btn-auth">ĐĂNG NHẬP</button>
        </form>

        <div class="auth-footer">
            Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a>
        </div>
    </div>

</body>
</html>