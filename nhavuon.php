<?php
$host     = 'localhost';
$dbname   = 'ht_truyxuat';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

// 1. Thống kê tổng diện tích của cả xã (Sửa lại chính xác theo cột ld_id_lo_dat)
$thong_ke_query = $pdo->query("SELECT SUM(ld_chieu_dai * ld_chieu_rong) as tong_dien_tich, COUNT(ld_id_lo_dat) as tong_so_lo FROM lo_dat");
$thong_ke = $thong_ke_query->fetch(PDO::FETCH_ASSOC);
$tong_dien_tich = $thong_ke['tong_dien_tich'] ?? 0;
$tong_so_lo = $thong_ke['tong_so_lo'] ?? 0;

// 2. Lấy danh sách tọa độ các lô đất (Sửa thành ld_id_lo_dat)
$bando_query = $pdo->query("SELECT ld_id_lo_dat, ld_dia_chi_lo_dat, ld_kinh_do, ld_vi_do FROM lo_dat WHERE ld_kinh_do IS NOT NULL AND ld_vi_do IS NOT NULL");
$cac_lo_dat = $bando_query->fetchAll(PDO::FETCH_ASSOC);

// 3. Lấy danh sách tất cả các chủ nhà vườn (Sửa nv_dia_chi_chu thành nv_dia_chi_nha theo ảnh)
$nhavuon_query = $pdo->query("SELECT nv_id_nha_vuon, nv_ho_ten_chu, nv_dia_chi_nha, nv_sdt, nv_email FROM chu_nha_vuon ORDER BY nv_ho_ten_chu ASC");
$danh_sach_nha_vuon = $nhavuon_query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Nhà Vườn & Bản Đồ HTX</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="nhavuon.css">
   
</head>
<body>
 <header>
        <?php include 'header.php'; ?>
    </header>
    <main>
    <div class="main-container">
        
        <div class="left-section">
            <h2 class="section-title">Bản đồ vùng sản xuất xã</h2>
            
            <div id="map"></div>
            
            <div class="stats-box">
                <h3>THỐNG KÊ DIỆN TÍCH HTX</h3>
                <div class="stats-number"><?php echo number_format($tong_dien_tich, 0, ',', '.'); ?> m²</div>
                <div class="stats-sub">Tổng số ô thửa đất đăng ký: <strong><?php echo $tong_so_lo; ?> lô đất</strong></div>
            </div>
        </div>


        <div class="right-section">
            <h2 class="section-title">Danh sách chủ nhà vườn</h2>
            
            <div class="nhavuon-grid">
                <?php if (!empty($danh_sach_nha_vuon)): ?>
                    <?php foreach ($danh_sach_nha_vuon as $nv): ?>
                        <div class="nhavuon-card">
                            
                            <div class="owner-name"><?php echo htmlspecialchars($nv['nv_ho_ten_chu']); ?></div>
                            
                            <div class="owner-info">
                                <div><strong>Mã số:</strong> <?php echo htmlspecialchars($nv['nv_id_nha_vuon']); ?></div>
                                <div><strong>SĐT:</strong> <?php echo htmlspecialchars($nv['nv_sdt']); ?></div>
                                <div><strong>Email:</strong> <?php echo htmlspecialchars($nv['nv_email'] ?: 'Chưa cập nhật'); ?></div>
                                <div><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($nv['nv_dia_chi_nha']); ?></div>
                            </div>
                            
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1; text-align: center; color: #7f8c8d;">Chưa có dữ liệu chủ nhà vườn nào trong hệ thống.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Thiết lập tâm bản đồ mặc định tại vùng đất nông nghiệp Phong Điền, Cần Thơ
        var map = L.map('map').setView([10.0074, 105.6728], 13);

        // Đổ nền bản đồ từ OpenStreetMap vệ tinh địa lý công cộng
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Đổ dữ liệu mảng từ PHP sang JSON javascript
        var cacLoDat = <?php echo json_encode($cac_lo_dat); ?>;
        
        // Quét mảng dữ liệu để cắm mốc (Marker)
        cacLoDat.forEach(function(lo) {
            if(lo.ld_vi_do && lo.ld_kinh_do) {
                // Sửa thành lo.ld_id_lo_dat cho khớp javascript dữ liệu trả về từ PDO
                L.marker([parseFloat(lo.ld_vi_do), parseFloat(lo.ld_kinh_do)])
                .addTo(map)
                .bindPopup("<b>Mã lô đất: " + lo.ld_id_lo_dat + "</b><br>Địa chỉ: " + lo.ld_dia_chi_lo_dat);
            }
        });
    </script>
    </main>
     <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>