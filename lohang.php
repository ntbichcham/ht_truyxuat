<?php
// 1. Cấu hình kết nối MySQL
$host = "localhost";
$username = "root"; 
$password = "";     
$dbname = "ht_truyxuat";

$conn = new mysqli($host, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập font chữ tiếng Việt
$conn->set_charset("utf8mb4");

// 2. Lấy thông tin người dùng (Admin)
$sql_admin = "SELECT nv_hoten, nv_vaitro FROM `nhan_vien_htx` LIMIT 1";
$res_admin = $conn->query($sql_admin);
$adminName = "Chưa có dữ liệu";
$role = "Chưa có vai trò";
if ($res_admin && $res_admin->num_rows > 0) {
    $row_admin = $res_admin->fetch_assoc();
    $adminName = $row_admin['nv_hoten'];
    $role = $row_admin['nv_vaitro'];
}

// 3. Xử lý bộ lọc tìm kiếm (Nếu người dùng nhập mã lô hoặc chọn trạng thái)
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';

// 4. Xây dựng câu lệnh SQL lấy danh sách lô hàng + JOIN bảng liên quan
$sql_lohang = "SELECT lh.lh_id, ns.ns_ten, cnv.cnv_hoten, lh.lh_ngay_thu_hoach, lh.lh_so_luong, lh.lh_trang_thai 
               FROM `lo_hang` lh
               LEFT JOIN `nong_san` ns ON lh.ns_id = ns.ns_id
               LEFT JOIN `chu_nha_vuon` cnv ON lh.cnv_id = cnv.cnv_id
               WHERE 1=1";

if (!empty($search)) {
    $sql_lohang .= " AND (lh.lh_id LIKE '%$search%' OR ns.ns_ten LIKE '%$search%' OR cnv.cnv_hoten LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $sql_lohang .= " AND lh.lh_trang_thai = '$status_filter'";
}

$sql_lohang .= " ORDER BY lh.lh_ngay_thu_hoach DESC";
$res_lohang = $conn->query($sql_lohang);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTX NÔNG NGHIỆP XÃ PHONG ĐIỀN - Quản Lý Lô Hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="lohang.css"> 
    
</head>
<body>

<div class="dashboard-container">
     <header>
        <?php include 'header_admin.php'; ?>
    </header>


    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <i class="fa-solid fa-boxes-stacked"></i> Quản Lý Danh Sách Lô Hàng
            </div>
            <a href="#" class="btn-add"><i class="fa-solid fa-plus"></i> Thêm Lô Hàng Mới</a>
        </div>

        <div class="filter-bar">
            <form method="GET" action="lohang.php" class="filter-form">
                <div class="form-group">
                    <input type="text" name="search" class="form-control" placeholder="Tìm mã lô, tên nông sản, thành viên..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="form-group">
                    <select name="status" class="form-control">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="Chờ xử lý" <?php if($status_filter == 'Chờ xử lý') echo 'selected'; ?>>Chờ xử lý</option>
                        <option value="Đã kiểm định" <?php if($status_filter == 'Đã kiểm định') echo 'selected'; ?>>Đã kiểm định</option>
                        <option value="Đang đóng gói" <?php if($status_filter == 'Đang đóng gói') echo 'selected'; ?>>Đang đóng gói</option>
                        <option value="Đã xuất kho" <?php if($status_filter == 'Đã xuất kho') echo 'selected'; ?>>Đã xuất kho</option>
                    </select>
                </div>
                <button type="submit" class="btn-filter"><i class="fa-solid fa-magnifying-glass"></i> Lọc</button>
                <?php if(!empty($search) || !empty($status_filter)): ?>
                    <a href="lohang.php" class="btn-clear">Xóa bộ lọc</a>
                <?php endif; ?>
            </form>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã Lô</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Hộ Thành Viên</th>
                    <th>Ngày Thu Hoạch</th>
                    <th>Số Lượng (kg)</th>
                    <th style="text-align: center;">Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res_lohang && $res_lohang->num_rows > 0): ?>
                    <?php while($row = $res_lohang->fetch_assoc()): 
                        // Logic thiết lập class CSS dựa trên tên trạng thái có trong database
                        $status_class = 'status-pending';
                        if ($row['lh_trang_thai'] == 'Đã kiểm định') $status_class = 'status-checked';
                        if ($row['lh_trang_thai'] == 'Đang đóng gói') $status_class = 'status-packing';
                        if ($row['lh_trang_thai'] == 'Đã xuất kho') $status_class = 'status-shipped';
                    ?>
                    <tr>
                        <td class="batch-id">#LH-<?php echo htmlspecialchars($row['lh_id']); ?></td>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($row['ns_ten'] ?? 'Chưa xác định'); ?></td>
                        <td><?php echo htmlspecialchars($row['cnv_hoten'] ?? 'N/A'); ?></td>
                        <td><?php echo (!empty($row['lh_ngay_thu_hoach'])) ? date('d/m/Y', strtotime($row['lh_ngay_thu_hoach'])) : '---'; ?></td>
                        <td><?php echo number_format($row['lh_so_luong'] ?? 0); ?></td>
                        <td style="text-align: center;">
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($row['lh_trang_thai'] ?? 'Chờ xử lý'); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #7f8c8d; padding: 30px;">
                            <i class="fa-regular fa-folder-open" style="font-size: 24px; margin-bottom: 10px; display:block;"></i>
                            Không tìm thấy dữ liệu lô hàng nào phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>