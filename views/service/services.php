<?php
if (!isset($categories) || !is_array($categories)) {
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../../repositories/CategoryRepository.php';
    require_once __DIR__ . '/../../services/CategoryService.php';
    $conn = $conn ?? (new Database())->connect();
    $categoryService = new CategoryService(new CategoryRepository($conn));
    $categories = array_map(
        fn($category) => $category->toArray(),
        $categoryService->getAllCategories()
    );
}

if (!isset($services) || !is_array($services)) {
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../../repositories/ServiceRepository.php';
    require_once __DIR__ . '/../../services/ServiceService.php';
    $conn = $conn ?? (new Database())->connect();
    $serviceService = new ServiceService(new ServiceRepository($conn));
    $services = array_map(
        fn($service) => $service->toArray(),
        $serviceService->getAllServices()
    );
} else {
    $services = array_map(
        fn($service) => $service instanceof Service ? $service->toArray() : $service,
        $services
    );
}

$categoryId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$currentCategory = $categories[0] ?? [
    'id' => 0,
    'name' => 'Hair',
    'description' => 'Chăm sóc và tạo kiểu tóc, tôn lên vẻ đẹp và phong cách riêng',
];

if ($categoryId !== null) {
    foreach ($categories as $category) {
        if ((int) $category['id'] === $categoryId) {
            $currentCategory = $category;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $currentCategory['name'] ?> – Hanna Hair &amp; Nail</title>
    <meta name="description"
        content="Hanna Hair &amp; Nail – Điểm đến làm đẹp chuyên nghiệp với dịch vụ chăm sóc móng, sơn gel, nail nghệ thuật, cắt uốn nhuộm tóc và gội đầu dưỡng sinh." />

    <!-- Google Fonts: Playfair Display & Be Vietnam Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Custom Styles -->
    <link rel="stylesheet" href="/public/css/style.css" />
</head>

<body id="top" class="page-service">

    <!-- ======================================================================
       HEADER (Shared component loaded from header.php)
       ====================================================================== -->
    <div id="header-include" class="sticky-top" data-include="/views/layouts/header.php" data-selector="header"
        data-active-nav="services"></div>

    <main>
        <!-- ====================================================================
         2. BREADCRUMB BAR (Trang chủ > Dịch vụ > Danh mục)
         ==================================================================== -->
        <nav class="intro-breadcrumb-bar" aria-label="Đường dẫn trang">
            <div class="container hanna-container">
                <ol class="intro-breadcrumb">
                    <li><a href="/views/home/index.php">Trang chủ</a></li>
                    <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
                    <li><a href="/views/home/index.php#dich-vu-noi-bat">Dịch vụ</a></li>
                    <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
                    <li class="is-current" aria-current="page"><?= $currentCategory['name'] ?></li>
                </ol>
            </div>
        </nav>

        <!-- ====================================================================
         3. DANH SÁCH DỊCH VỤ
         ==================================================================== -->
        <section class="featured-section" id="dich-vu-hair">
            <div class="container hanna-container">
                <div class="section-heading">
                    <span class="section-eyebrow">Hanna</span>
                    <h2 class="section-title"><?= $currentCategory['name'] ?></h2>
                    <p class="section-subtitle"><?= $currentCategory['description'] ?></p>
                </div>

                <div class="service-load-wrap" data-load-more-container>
                    <div class="row g-3 py-4" data-load-more-grid data-initial="16" data-initial-responsive="4"
                        data-load-mode="double">
                        <?php foreach ($services as $service): ?>
                            <div class="col-lg-3 col-sm-6">
                                <article class="service-card">
                                    <div class="service-card__frame">
                                        <div class="service-card__img-box">
                                            <img src="<?= $service['main_image'] ?>" alt="<?= $service['name'] ?>" />
                                        </div>
                                    </div>
                                    <h3 class="service-card__name"><?= $service['name'] ?></h3>
                                    <p class="service-card__price"><?= number_format($service['price'], 0, ',', '.') ?>đ</p>
                                    <a class="service-card__link" href="/index.php/service-detail?name=<?= urlencode($service['name']) ?>">
                                        <span>Xem chi tiết</span>
                                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt=""
                                            width="18" height="14" />
                                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt=""
                                            width="18" height="14" />
                                    </a>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="text-center mt-2" data-load-more-wrap>
                        <button type="button" class="btn-hanna-pill btn-hanna-pill--down" data-load-more-btn>
                            <span class="btn-hanna-pill__inner">
                                <span>Xem thêm</span>
                                <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====================================================================
             4. SEO INTRO — DỊCH VỤ TẠI HANNA
             ==================================================================== -->
        <section class="seo-intro-section">
            <div class="container hanna-container">
                <div class="seo-intro-box">
                    <h2 class="seo-intro-title">Dịch vụ <?= $currentCategory['name'] ?> tại Hanna</h2>
                    <p class="seo-intro-text" id="seoIntroText">
                        Hanna là điểm đến chăm sóc sắc đẹp và thư giãn với các dịch vụ làm móng, chăm sóc tóc và gội đầu
                        dưỡng sinh. Hướng đến vẻ đẹp tự nhiên và sự tinh tế, Hanna mang đến không gian nhẹ nhàng, thanh
                        lịch, nơi mỗi khách hàng được chăm sóc và nâng niu trong từng khoảnh khắc. Với sự tận tâm và
                        chỉn chu trong từng dịch vụ, Hanna mong muốn giúp bạn thêm tự tin, rạng rỡ và tìm lại sự cân
                        bằng
                        giữa nhịp sống hiện đại.
                    </p>
                    <button type="button" class="btn-hanna-pill btn-hanna-pill--down" id="seoToggleBtn"
                        aria-expanded="false">
                        <span class="btn-hanna-pill__inner">
                            <span id="seoToggleLabel">Xem thêm bài viết</span>
                            <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                        </span>
                    </button>
                </div>
            </div>
        </section>

    </main>
    <div id="footer-include" data-include="/views/layouts/footer.html" data-selector="footer"></div>

    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main Interactions & Partials Loader (jQuery) -->
    <script src="/public/js/main.js"></script>
</body>

</html>