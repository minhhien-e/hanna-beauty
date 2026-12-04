<?php
// 1. Hero Banner
require __DIR__ . '/sections/hero.php';
?>

<!-- 2. Về Hanna + Marquee -->
<div id="about-include">
  <?php require __DIR__ . '/../about.php'; ?>
</div>

<?php
// 3. Dịch vụ nổi bật
require __DIR__ . '/sections/featured_services.php';

// 4. Bảng giá dịch vụ
require __DIR__ . '/sections/pricing.php';

// 5. Danh mục dịch vụ (Hair / Nails / Spa)
require __DIR__ . '/sections/category_services.php';

// 6. Quote Banner
require __DIR__ . '/sections/quote_banner.php';

// 7. Album ảnh
require __DIR__ . '/sections/album.php';

// 8. Cảm nhận của khách hàng
require __DIR__ . '/sections/testimonials.php';

// 9. Tin tức
require __DIR__ . '/sections/news.php';

// 10. Đặt lịch
require __DIR__ . '/sections/booking.php';

// 11. SEO Intro
require __DIR__ . '/sections/seo_intro.php';
