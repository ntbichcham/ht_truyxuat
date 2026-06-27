<?php
$host     = 'localhost';
$dbname   = 'ht_truyxuat';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

// ── Lấy danh sách sản phẩm (Lô hàng đã duyệt và bán ra thị trường) ──
$sql = "
    SELECT 
        lh.lh_id_lo_hang, 
        lh.lh_ngay_san_xuat, 
        lh.lh_ngay_het_han, 
        lh.lh_trang_thai_duyet,
        lh.lh_hinh_anh,
        ns.ns_ten_nong_san,
        mq.qr_id
    FROM lo_hang lh
    INNER JOIN mua_vu mv ON lh.mv_id_mua_vu = mv.mv_id_mua_vu
    INNER JOIN giong_cay gc ON mv.gc_id_giong_cay = gc.gc_id_giong_cay
    INNER JOIN nong_san ns ON gc.ns_id_nong_san = ns.ns_id_nong_san
    LEFT JOIN ma_qr mq ON lh.lh_id_lo_hang = mq.lh_id_lo_hang
    WHERE lh.lh_trang_thai_duyet = 1
    ORDER BY lh.lh_ngay_san_xuat DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm xuất bản</title>
     <link rel="stylesheet" href="sanpham.css">
</head>
<body>
     <header>
        <?php include 'header.php'; ?>
    </header>
    <main>
        <section class="products-dashboard">
             <div class="products-container">
                <div class="products-header">
                     <h2>Các sản phẩm của Xã</h2>
                     <a href="#" class="view-all">Xem tất cả</a>
                </div>
        
                <div class="products-grid">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                
                                <div class="product-img-wrapper">
                                    <img src="images/<?php echo htmlspecialchars($product['lh_hinh_anh']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['ns_ten_nong_san']); ?>">
                                </div>

                                <h3 class="product-name"><?php echo htmlspecialchars($product['ns_ten_nong_san']); ?></h3>
                                
                                <p class="product-code">MÃ LÔ: <?php echo htmlspecialchars($product['lh_id_lo_hang']); ?></p>
                                
                                <div class="product-qr-wrapper">
                                    <?php if (!empty($product['qr_id'])): ?>
                                        <img src="qrcodes/<?php echo htmlspecialchars($product['qr_id']); ?>.png" class="qr-img" alt="Mã QR">
                                        <div class="qr-code-text">Mã QR: <?php echo htmlspecialchars($product['qr_id']); ?></div>
                                    <?php else: ?>
                                        <div class="qr-code-text" style="color: red; font-weight: bold;">Chưa cấu hình QR</div>
                                    <?php endif; ?>
                                </div>

                                <div class="product-footer">
                                    <span class="badge vietgap">VIETGAP</span>
                                    <span class="farm-count">NSX: <?php echo date('d/m/Y', strtotime($product['lh_ngay_san_xuat'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; width: 100%; color: #7f8c8d;">Hiện tại chưa có lô hàng nào được xuất bản ra thị trường.</p>
                    <?php endif; ?>
                 </div>
             </div>
        </section>
    </main>

     <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>