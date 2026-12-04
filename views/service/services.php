<!-- ====================================================================
     2. BREADCRUMB BAR (Trang chủ > Dịch vụ > Danh mục)
     ==================================================================== -->
<nav class="intro-breadcrumb-bar" aria-label="Đường dẫn trang">
    <div class="container hanna-container">
        <ol class="intro-breadcrumb">
            <li><a href="/">Trang chủ</a></li>
            <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
            <li><a href="/#dich-vu-noi-bat">Dịch vụ</a></li>
            <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
            <li class="is-current" aria-current="page">
                <?= htmlspecialchars($currentCategory['name'], ENT_QUOTES, 'UTF-8') ?>
            </li>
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
            <h2 class="section-title"><?= htmlspecialchars($currentCategory['name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="section-subtitle"><?= htmlspecialchars($currentCategory['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="service-load-wrap" data-load-more-container>
            <div class="row g-3 py-4" data-load-more-grid data-initial="16" data-initial-responsive="4"
                data-load-mode="double">
                <?php if (empty($services)): ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">Hiện chưa có dịch vụ nào trong danh mục này.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($services as $service): ?>
                        <div class="col-lg-3 col-sm-6">
                            <article class="service-card">
                                <div class="service-card__frame">
                                    <div class="service-card__img-box">
                                        <img src="<?= htmlspecialchars($service['main_image'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') ?>" />
                                    </div>
                                </div>
                                <h3 class="service-card__name"><?= htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="service-card__price"><?= number_format((int) $service['price'], 0, ',', '.') ?>đ</p>
                                <a class="service-card__link"
                                    href="/service-detail?name=<?= urlencode($service['name']) ?>">
                                    <span>Xem chi tiết</span>
                                    <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                                        height="14" />
                                    <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                                        height="14" />
                                </a>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
            <h2 class="seo-intro-title">Dịch vụ <?= htmlspecialchars($currentCategory['name'], ENT_QUOTES, 'UTF-8') ?> tại Hanna</h2>
            <p class="seo-intro-text" id="seoIntroText">
                Hanna là điểm đến chăm sóc sắc đẹp và thư giãn với các dịch vụ làm móng, chăm sóc tóc và gội đầu
                dưỡng sinh. Hướng đến vẻ đẹp tự nhiên và sự tinh tế, Hanna mang đến không gian nhẹ nhàng, thanh
                lịch, nơi mỗi khách hàng được chăm sóc và nâng niu trong từng khoảnh khắc. Với sự tận tâm và
                chỉn chu trong từng dịch vụ, Hanna mong muốn giúp bạn thêm tự tin, rạng rỡ và tìm lại sự cân bằng
                giữa nhịp sống hiện đại.
            </p>
            <button type="button" class="btn-hanna-pill btn-hanna-pill--down" id="seoToggleBtn" aria-expanded="false">
                <span class="btn-hanna-pill__inner">
                    <span id="seoToggleLabel">Xem thêm bài viết</span>
                    <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                </span>
            </button>
        </div>
    </div>
</section>
