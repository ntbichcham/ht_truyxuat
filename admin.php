<?php
// 1. Cấu hình kết nối MySQL
$host = "localhost";
$username = "root"; 
$password = "";     
$dbname = "ht_truyxuat";

// BẮT BUỘC: session_start() phải ở dòng đầu tiên, trước mọi câu lệnh khác
session_start();

// Nếu chưa đăng nhập HOẶC đăng nhập rồi nhưng không phải quyền admin -> Đuổi về trang đăng nhập
if (!isset($_SESSION['user_logged_in']) || $_SESSION['vaitro'] !== 'admin') {
    header("Location: dangnhap.php");
    exit();
}

$conn = new mysqli($host, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập font chữ tiếng Việt
$conn->set_charset("utf8mb4");

$current_user_id = $_SESSION['user_id'];
$adminName = $_SESSION['tennguoidung']; // Tên mặc định lấy từ bảng tài khoản
$role = "Quản trị viên";

$sql_admin = "SELECT nv.nv_hoten, nv.nv_vaitro 
              FROM nhan_vien_htx nv 
              WHERE nv.id_taikhoan = ?";
$stmt_admin = $conn->prepare($sql_admin);
if ($stmt_admin) {
    $stmt_admin->bind_param("i", $current_user_id);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();
    if ($result_admin && $result_admin->num_rows > 0) {
        $row_admin = $result_admin->fetch_assoc();
        $adminName = $row_admin['nv_hoten'];
        $role = $row_admin['nv_vaitro'];
    }
    $stmt_admin->close();
}

// Thống kê mặc định ban đầu
$stats = [
    'members' => 0,
    'total_batches' => 0,
    'area' => 0,
    'alerts' => 0
];

// 1. Đếm số hộ thành viên
$sql_members = "SELECT COUNT(*) AS total FROM `chu_nha_vuon`";
$res_members = $conn->query($sql_members);
if ($res_members) {
    $stats['members'] = $res_members->fetch_assoc()['total'];
}

// 2. Đếm tổng lô hàng trong tháng này
$sql_batches = "SELECT COUNT(*) AS total FROM `lo_hang` WHERE MONTH(`ngay_thu_hoach`) = MONTH(CURRENT_DATE()) AND YEAR(`ngay_thu_hoach`) = YEAR(CURRENT_DATE())";
$res_batches = $conn->query($sql_batches);
if ($res_batches) {
    $stats['total_batches'] = $res_batches->fetch_assoc()['total'];
} else {
    // Dự phòng nếu lỗi cột ngay_thu_hoach
    $sql_batches_all = "SELECT COUNT(*) AS total FROM `lo_hang`";
    $res_batches_all = $conn->query($sql_batches_all);
    if ($res_batches_all) $stats['total_batches'] = $res_batches_all->fetch_assoc()['total'];
}

// 3. Tính tổng diện tích lô đất
$sql_area = "SELECT SUM(`dien_tich`) AS total FROM `lo_dat`";
$res_area = $conn->query($sql_area);
if ($res_area) {
    $row_area = $res_area->fetch_assoc();
    $stats['area'] = $row_area['total'] ? $row_area['total'] : 0;
}

// 4. Đếm số cảnh báo biên bản kiểm tra
$sql_alerts = "SELECT COUNT(*) AS total FROM `bien_ban_kiem_tra`";
$res_alerts = $conn->query($sql_alerts);
if ($res_alerts) {
    $stats['alerts'] = $res_alerts->fetch_assoc()['total'];
}

// 5. Lấy danh sách lô hàng vừa thu hoạch (Bổ sung dữ liệu thực tế cho bảng hiển thị)
$recent_batches = [];
$sql_recent = "SELECT lh.lh_id AS id, ns.ns_ten AS product, cnv.nv_ho_ten_chu AS member, lh.ngay_thu_hoach AS date 
               FROM lo_hang lh
               LEFT JOIN nong_san ns ON lh.ns_id = ns.ns_id
               LEFT JOIN lo_dat ld ON lh.id_lodat = ld.id_lodat
               LEFT JOIN chu_nha_vuon cnv ON ld.id_chunhavuon = cnv.id_chunhavuon
               ORDER BY lh.ngay_thu_hoach DESC LIMIT 5";
$res_recent = $conn->query($sql_recent);
if ($res_recent && $res_recent->num_rows > 0) {
    while ($row_recent = $res_recent->fetch_assoc()) {
        $recent_batches[] = [
            'id' => $row_recent['id'],
            'product' => $row_recent['product'] ?? 'Nông sản',
            'member' => $row_recent['member'] ?? 'N/A',
            'date' => $row_recent['date'],
            'status' => 'Đã xử lý',
            'status_class' => 'status-success' // class tương ứng trong file css của bạn
        ];
    }
}

// 6. TRUY XUẤT PHÂN BỔ CÂY TRỒNG
$crop_distribution = [];
$available_colors = ['#00a65a', '#f39c12', '#00c0ef', '#dd4b39', '#605ca8', '#001f3f', '#39cccccc'];

$sql_total_lh = "SELECT COUNT(*) AS total FROM `lo_hang`";
$res_total_lh = $conn->query($sql_total_lh);
$total_lh_count = 0;
if ($res_total_lh) {
    $total_lh_count = $res_total_lh->fetch_assoc()['total'];
}

if ($total_lh_count > 0) {
    $sql_crop = "SELECT ns.ns_ten AS name, COUNT(lh.lh_id) AS qty 
                 FROM `lo_hang` lh 
                 INNER JOIN `nong_san` ns ON lh.ns_id = ns.ns_id 
                 GROUP BY lh.ns_id";
    $res_crop = $conn->query($sql_crop);
    
    $color_index = 0;
    if ($res_crop && $res_crop->num_rows > 0) {
        while ($row_crop = $res_crop->fetch_assoc()) {
            $percentage = round(($row_crop['qty'] / $total_lh_count) * 100);
            $current_color = $available_colors[$color_index % count($available_colors)];
            
            $crop_distribution[] = [
                'name' => $row_crop['name'],
                'percentage' => $percentage,
                'color' => $current_color
            ];
            $color_index++;
        }
    }
} else {
    $crop_distribution = [
        ['name' => 'Chưa có dữ liệu', 'percentage' => 0, 'color' => '#7f8c8d']
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css"> 
</head>
<body>

<div class="dashboard-container">
   <header>
        <?php include 'header_admin.php'; ?>
    </header>

    <main class="main-content">
        <div style="margin-bottom: 20px; padding: 10px 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <h2>Xin chào, <span style="color: #2e7d32;"><?php echo htmlspecialchars($adminName); ?></span> (<?php echo htmlspecialchars($role); ?>)</h2>
        </div>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-members"><i class="fa-solid fa-users"></i></div>
                <div class="stat-details">
                    <p>Hộ Thành Viên</p>
                    <h3><?php echo number_format($stats['members']); ?></h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-batches"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="stat-details">
                    <p>Tổng Lô Hàng</p>
                    <h3><?php echo number_format($stats['total_batches']); ?></h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-area"><i class="fa-solid fa-map-location-dot"></i></div>
                <div class="stat-details">
                    <p>Diện Tích Canh Tác</p>
                    <h3><?php echo number_format($stats['area'], 1); ?><span>ha</span></h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-alerts"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="stat-details">
                    <p>Cảnh Báo Kỹ Thuật</p>
                    <h3 style="color: #c62828;"><?php echo sprintf("%02d", $stats['alerts']); ?></h3>
                </div>
            </div>
        </section>

        <div class="dashboard-grid">
            <section class="panel-left">
                <div class="panel-header">
                    <div class="panel-title">
                        <i class="fa-solid fa-basket-shopping"></i> Danh Sách Lô Hàng Vừa Thu hoạch
                    </div>
                    <a href="#" class="btn-view-all">Xem tất cả</a>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã Lô</th>
                            <th>Sản Phẩm</th>
                            <th>Thành Viên</th>
                            <th>Ngày Thu Hoạch</th>
                            <th style="text-align: center;">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_batches)): ?>
                            <?php foreach($recent_batches as $batch): ?>
                            <tr>
                                <td class="batch-id"><?php echo htmlspecialchars($batch['id']); ?></td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($batch['product']); ?></td>
                                <td><?php echo htmlspecialchars($batch['member']); ?></td>
                                <td><?php echo htmlspecialchars($batch['date']); ?></td>
                                <td style="text-align: center;">
                                    <span class="status-badge <?php echo $batch['status_class']; ?>">
                                        <?php echo htmlspecialchars($batch['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 20px;">Không có dữ liệu lô hàng nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <aside class="panel-right">
                <div class="qr-card">
                    <div class="qr-title">Truy Xuất Nhanh QR</div>
                    <div class="qr-container">
                        <div class="qr-mock"></div>
                    </div>
                    <div class="qr-desc">
                        Quét mã để kiểm tra thông tin chi tiết lô hàng mẫu VietGAP-2023.
                    </div>
                    <div class="qr-details">
                        <div class="qr-row">
                            <span>Loại trái cây:</span>
                            <span>Bưởi Da Xanh</span>
                        </div>
                        <div class="qr-row">
                            <span>Tiêu chuẩn:</span>
                            <span class="badge-vietgap">VIETGAP</span>
                        </div>
                        <div class="qr-row">
                            <span>Mã số vùng trồng:</span>
                            <span>VN-BM-045</span>
                        </div>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="chart-title">Phân Bổ Cây Trồng</div>
                    <div class="chart-content">
                        <div class="circle-chart"></div>
                        <div class="chart-legends">
                            <?php foreach($crop_distribution as $crop): ?>
                            <div class="legend-item">
                                <div class="legend-label">
                                    <span class="legend-dot" style="background-color: <?php echo $crop['color']; ?>;"></span>
                                    <span><?php echo htmlspecialchars($crop['name']); ?></span>
                                </div>
                                <span class="legend-value"><?php echo $crop['percentage']; ?>%</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</div>

</body>
</html>