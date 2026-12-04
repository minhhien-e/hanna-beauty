<?php
$e = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!-- ====================================================================
     1. HERO BANNER (Salon Photo + White HANNA Logo)
     ==================================================================== -->
<section class="intro-hero sd-hero" aria-label="Banner dịch vụ Hanna Hair &amp; Nail">
  <img class="intro-hero__bg" src="/public/assets/images/detail-hero-bg.png"
    alt="Không gian tạo kiểu tóc chuyên nghiệp tại Hanna Hair &amp; Nail" />
  <div class="intro-hero__overlay sd-hero__overlay" aria-hidden="true"></div>
  <div class="intro-hero__logo-wrap" data-reveal="zoom">
    <img class="intro-hero__logo" src="/public/assets/images/detail-hero-logo.png" alt="HANNA Hair &amp; Nail"
      width="535" height="185" />
  </div>
</section>

<!-- ====================================================================
     2. BREADCRUMB BAR (Trang chủ > Dịch vụ > Danh mục > Tên dịch vụ)
     ==================================================================== -->
<nav class="intro-breadcrumb-bar" aria-label="Đường dẫn trang">
  <div class="container hanna-container">
    <ol class="intro-breadcrumb">
      <li><a href="/">Trang chủ</a></li>
      <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
      <li><a href="/#dich-vu-noi-bat">Dịch vụ</a></li>
      <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
      <li>
        <a href="/service?id=<?= (int) ($result['category_id'] ?? 0) ?>">
          <?= $e($categoryName ?? 'Dịch vụ') ?>
        </a>
      </li>
      <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
      <li class="is-current" aria-current="page"><?= $e($result['name']) ?></li>
    </ol>
  </div>
</nav>

<!-- ====================================================================
     3. THÔNG TIN & CHI TIẾT DỊCH VỤ
     ==================================================================== -->
<section class="sd-main-section" id="thong-tin-dich-vu">
  <div class="container hanna-container">
    <!-- Top Overview: Left Gallery + Right Service Info -->
    <div class="sd-overview">
      <!-- Gallery Column -->
      <div class="sd-gallery" data-reveal="left" data-sd-gallery>
        <div class="sd-thumbs" role="list" aria-label="Ảnh góc chụp khác">
          <?php foreach ($result['images'] ?? [] as $index => $image): ?>
            <button type="button" class="sd-thumb-btn" data-sd-thumb
              data-src="<?= $e($image) ?>"
              data-alt="<?= $e($result['name']) ?> - Ảnh <?= $index + 1 ?>"
              aria-label="Xem ảnh <?= $index + 1 ?>">
              <img src="<?= $e($image) ?>" alt="<?= $e($result['name']) ?> - Ảnh <?= $index + 1 ?>" />
            </button>
          <?php endforeach; ?>
        </div>

        <div class="sd-main-photo" data-sd-main-wrap>
          <img id="sdMainPhoto" src="<?= $e($result['main_image']) ?>" alt="<?= $e($result['name']) ?>"
            data-default-src="<?= $e($result['main_image']) ?>" data-default-alt="<?= $e($result['name']) ?>"
            data-lightbox="<?= $e($result['main_image']) ?>"
            data-caption="<?= $e($result['name']) ?> – Hanna Hair &amp; Nail" />
        </div>
      </div>

      <!-- Info Column -->
      <div class="sd-info" data-reveal="right">
        <h1 class="sd-title"><?= $e($result['name']) ?></h1>

        <div class="sd-price-row">
          <span class="sd-price-label">Giá:</span>
          <span class="sd-price-value"><?= number_format((int) ($result['price'] ?? 0), 0, ',', '.') ?>đ</span>
        </div>

        <hr class="sd-divider" />

        <div class="sd-desc-block">
          <h2 class="sd-desc-heading">Mô tả dịch vụ</h2>
          <p class="sd-desc-text"><?= nl2br($e($result['description'])) ?></p>
        </div>

        <hr class="sd-divider" />

        <div class="sd-actions">
          <a class="sd-consult-pill" href="#dat-lich">
            <span class="sd-consult-pill__btn">Đặt lịch</span>
            <span class="sd-consult-pill__text">Liên hệ nhận tư vấn</span>
          </a>

          <a class="sd-hotline-btn" href="tel:0333557755" aria-label="Gọi ngay hotline 0333557755">
            <span class="sd-hotline-btn__inner">
              <img src="/public/assets/icons/detail-phone-red.svg" alt="" width="36" height="36" />
              <span>0333557755</span>
            </span>
          </a>
        </div>
      </div>
    </div>

    <!-- Detailed Article Box -->
    <article class="sd-article-card" id="chi-tiet-dich-vu" data-reveal="up">
      <h2 class="sd-article-card__heading">Chi tiết dịch vụ</h2>

      <!-- Interactive Table of Contents -->
      <div class="sd-toc" data-sd-toc>
        <button type="button" class="sd-toc__header" id="sdTocToggle" aria-expanded="false"
          aria-controls="sdTocList">
          <span class="sd-toc__title-group">
            <img src="/public/assets/icons/detail-toc-list.svg" alt="" width="24" height="24" />
            <span>Mục lục</span>
          </span>
          <span class="sd-toc__caret" aria-hidden="true">
            <img src="/public/assets/icons/detail-toc-caret.svg" alt="" width="14" height="9" />
          </span>
        </button>
        <div class="sd-toc__body" id="sdTocList" hidden>
          <ol class="sd-toc__list">
            <li><a href="#sd-sec-1">1. <?= $e($result['name']) ?></a></li>
            <li><a href="#sd-sec-2">2. Chi tiết thực hiện tại Hanna</a></li>
          </ol>
        </div>
      </div>

      <!-- Collapsible Article Content -->
      <div class="sd-article-body" id="sdArticleBody">
        <section class="sd-article-section" id="sd-sec-1">
          <h3 class="sd-article-section__title"><?= $e($result['name']) ?></h3>
          <p class="sd-article-section__text"><?= nl2br($e($result['description'])) ?></p>
          <figure class="sd-article-figure">
            <img src="<?= $e($result['main_image']) ?>" alt="<?= $e($result['name']) ?>"
              data-lightbox="<?= $e($result['main_image']) ?>"
              data-caption="<?= $e($result['name']) ?> – Hanna Hair &amp; Nail" />
          </figure>
        </section>

        <section class="sd-article-section" id="sd-sec-2">
          <h3 class="sd-article-section__title">Chi tiết thực hiện tại Hanna</h3>
          <p class="sd-article-section__text"><?= nl2br($e($result['content'])) ?></p>
        </section>
      </div>

      <!-- Soft Bottom Fade & Expand Toggle -->
      <div class="sd-article-footer">
        <button type="button" class="btn-hanna-pill btn-hanna-pill--down" id="sdArticleToggle" aria-expanded="false"
          aria-controls="sdArticleBody">
          <span class="btn-hanna-pill__inner">
            <span id="sdArticleToggleLabel">Xem thêm bài viết</span>
            <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
          </span>
        </button>
      </div>
    </article>
  </div>
</section>

<?php
// 4. ĐẶT LỊCH — HẸN LỊCH CÙNG HANNA (Shared Booking Partial)
$bookingSectionClass = 'sd-booking-section';
require __DIR__ . '/../home/sections/booking.php';
?>

<!-- ====================================================================
     5. DỊCH VỤ TƯƠNG TỰ
     ==================================================================== -->
<section class="sd-related-section" id="dich-vu-tuong-tu">
  <div class="container hanna-container">
    <div class="section-heading" data-reveal="up">
      <span class="section-eyebrow">Hanna</span>
      <h2 class="section-title">Dịch vụ tương tự</h2>
    </div>

    <div class="sd-related-grid">
      <?php foreach ($result['relatedServices'] ?? [] as $related): ?>
        <article class="service-card" data-reveal="up">
          <div class="service-card__frame">
            <div class="service-card__img-box">
              <img src="<?= $e($related['main_image']) ?>" alt="<?= $e($related['name']) ?>" />
            </div>
          </div>
          <h3 class="service-card__name"><?= $e($related['name']) ?></h3>
          <p class="service-card__price"><?= number_format((int) ($related['price'] ?? 0), 0, ',', '.') ?>đ</p>
          <a class="service-card__link" href="/service-detail?name=<?= urlencode((string) ($related['name'] ?? '')) ?>">
            <span>Xem chi tiết</span>
            <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18" height="14" />
            <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18" height="14" />
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
