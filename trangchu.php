<?php

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="trangchu.css">
    <title>Trang chủ - Truy xuất nguồn gốc trái cây</title>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>

    <main>
      <section class="search-section">
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Nhập mã số lô hàng hoặc mã QR (Ví dụ: HB-XO-001)">
        <button class="search-btn">Truy xuất ngay</button>
    </div>
</section>

<section class="products-dashboard">
    <div class="products-container">
        <div class="products-header">
            <h2>Sản phẩm tiêu biểu của Xã</h2>
            <a href="#" class="view-all">Xem tất cả</a>
        </div>
        
        <div class="products-grid">
            <div class="product-card">
                <div class="product-img-wrapper">
                    <img src="images/xoai_cat_1.jpg" alt="Xoài Cát Chu">
                </div>
                <h3 class="product-name">Xoài Cát Chu</h3>
                <p class="product-code">MÃ VÙNG: VC-0291</p>
                <div class="product-footer">
                    <span class="badge vietgap">VIETGAP</span>
                    <span class="farm-count">24 Nhà vườn</span>
                </div>
            </div>

            <div class="product-card">
                <div class="product-img-wrapper">
                    <img src="images/sau_rieng_1.jpg" alt="Sầu Riêng Ri6">
                </div>
                <h3 class="product-name">Sầu Riêng Ri6</h3>
                <p class="product-code">MÃ VÙNG: VC-0342</p>
                <div class="product-footer">
                   <span class="badge vietgap">VIETGAP</span>
                    <span class="farm-count">18 Nhà vườn</span>
                </div>
            </div>

            <div class="product-card">
                <div class="product-img-wrapper">
                    <img src="images/dau_.jpg" alt="Dâu Hạ Châu">
                </div>
                <h3 class="product-name">Dâu Hạ Châu</h3>
                <p class="product-code">MÃ VÙNG: VC-0115</p>
                <div class="product-footer">
                    <span class="badge vietgap">VIETGAP</span>
                    <span class="farm-count">12 Nhà vườn</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="introduce-1">
          <div class="text-intro-1">
           <h2>Số hóa nông nghiệp-Khẳng định giá trị nông sản Việt</h2>
Trong kỷ nguyên số, niềm tin của người tiêu dùng đối với chất lượng nông sản là yếu tố quyết định. 
Hệ thống của chúng tôi ra đời với mục tiêu hiện đại hóa quy trình sản xuất nông nghiệp
 thông qua việc xây dựng Nhật ký canh tác điện tử (E-logbook). 
Không còn những cuốn sổ ghi chép tay dễ thất lạc, giờ đây mọi hoạt động bón phân, phun thuốc, 
tưới tiêu hay thu hoạch của nông hộ đều được cập nhật theo thời gian thực kèm hình ảnh trực quan.
Đối với các Hợp tác xã và Doanh nghiệp, hệ thống là công cụ đắc lực hỗ trợ giám sát, 
quản lý vùng trồng và kiểm duyệt thông tin nghiêm ngặt, 
đảm bảo nông sản luôn đáp ứng các tiêu chuẩn khắt khe như VietGAP, GlobalGAP. 
Chúng tôi tin rằng, sự nghiêm túc trong quy trình 
canh tác chính là chìa khóa nâng tầm thương hiệu trái cây Việt Nam.
          </div>
          <div class="img-intro-1">
            <img src="images/trangchu1.jpg">
          </div>
</section>
    
<section class="features-section">
    <div class="features-header">
        <h2>Giá trị cốt lõi của hệ thống</h2>
        <p>Giải pháp công nghệ toàn diện kết nối các mắt xích trong chuỗi cung ứng nông sản</p>
    </div>

    <div class="features-container">
        <div class="feature-card">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-user-gear"></i>
            </div>
            <h3 class="feature-title">Đối với Nhà Nông</h3>
            <p class="feature-subtitle">Đơn giản hóa canh tác
                Thay thế hoàn toàn nhật ký giấy bằng ứng dụng số tiện lợi.
                 Dễ dàng khai báo thông tin vùng trồng, cập nhật lịch trình chăm sóc
                  theo thời gian thực và ghi nhận sản lượng thu hoạch nhanh chóng ngay tại vườn.</p>
        </div>

        <div class="feature-card highlighted">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-building-shield"></i>
            </div>
            <h3 class="feature-title">Đối với Quản trị viên (HTX)</h3>
            <p class="feature-subtitle">Giám sát thông minh
                Công cụ quản lý tổng thể danh sách nông hộ,
                 danh mục vật tư được phép sử dụng và theo dõi sát sao tiến độ mùa vụ. 
                 Chủ động khởi tạo, quản lý mã QR định danh cho từng lô hàng nhằm bảo vệ uy tín thương hiệu.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h3 class="feature-title">Đối với Người Tiêu Dùng</h3>
            <p class="feature-subtitle">Quét mã an tâm
                Không cần cài đặt ứng dụng phức tạp. 
                Chỉ với một thao tác quét mã QR đơn giản bằng camera điện thoại hoặc Zalo, 
                toàn bộ "dòng thời gian" từ nguồn gốc nhà vườn, lịch sử chăm sóc đến ngày thu hoạch 
                sẽ hiển thị minh bạch trước mắt bạn.</p>
        </div>
    </div>
</section>
<section class="slogan-cta-section">
    <div class="slogan-cta-container">
        <div class="slogan-icon">
            <i class="fa-solid fa-leaf"></i>
        </div>
        <h2 class="slogan-text">
            "Quét mã thông minh - An tâm chọn lối sống xanh cùng Trái cây Việt sạch chuẩn."
        </h2>
        <p class="slogan-subtext">Đồng hành cùng nông sản Việt, hướng tới nền nông nghiệp số minh bạch và an toàn.</p>
        <div class="slogan-action">
            <button class="cta-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
                <i class="fa-solid fa-qrcode" style="margin-right: 8px;"></i> Quét mã ngay
            </button>
        </div>
    </div>
</section>

    </main>

    <footer>
        <?php include 'footer.php'; ?>
    </footer>

    <script>
        function goToBanner(index) {
            const slider = document.getElementById('bannerSlider');
            const dots = document.querySelectorAll('.banner-dots .dot');
            
            // Dịch chuyển thanh slider theo chiều ngang (mỗi slide chiếm 100% chiều rộng)
            slider.style.transform = `translateX(-${index * 100}%)`;
            
            // Cập nhật trạng thái hiển thị của các dấu chấm
            dots.forEach(dot => dot.classList.remove('active'));
            dots[index].classList.add('active');
        }
    </script>
</body>
</html>