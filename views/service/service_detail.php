<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $result['name'] ?> – Hanna Hair &amp; Nail</title>
  <meta name="description" content="<?= $result['description'] ?>" />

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

<body id="top" class="page-service-detail">

  <!-- ======================================================================
       HEADER (Shared component loaded from header.html)
       ====================================================================== -->
  <div id="header-include" class="sticky-top" data-include="/views/layouts/header.php" data-selector="header"
    data-active-nav="services"></div>

  <main>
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
         2. BREADCRUMB BAR (Trang chủ > Dịch vụ > Hair > Tóc uốn lọn lớn dự tiệc)
         ==================================================================== -->
    <nav class="intro-breadcrumb-bar" aria-label="Đường dẫn trang">
      <div class="container hanna-container">
        <ol class="intro-breadcrumb">
          <li><a href="/views/home/index.php">Trang chủ</a></li>
          <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
          <li><a href="/views/home/index.php#dich-vu-noi-bat">Dịch vụ</a></li>
          <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
          <li><a href="/views/service/services.php?id=<?= $result['category_id'] ?>">Hair</a></li>
          <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
          <li class="is-current" aria-current="page"><?= $result['name'] ?></li>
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
              <?php foreach ($result['images'] as $index => $image): ?>
                <button type="button" class="sd-thumb-btn" data-sd-thumb
                  data-src="<?= $image ?>"
                  data-alt="<?= $result['name'] ?> - Ảnh <?= $index + 1 ?>"
                  aria-label="Xem ảnh <?= $index + 1 ?>">
                  <img src="<?= $image ?>" alt="<?= $result['name'] ?> - Ảnh <?= $index + 1 ?>" />
                </button>
              <?php endforeach; ?>
            </div>

            <div class="sd-main-photo" data-sd-main-wrap>
              <img id="sdMainPhoto" src="<?= $result['main_image'] ?>" alt="<?= $result['name'] ?>"
                data-default-src="<?= $result['main_image'] ?>" data-default-alt="<?= $result['name'] ?>"
                data-lightbox="<?= $result['main_image'] ?>"
                data-caption="<?= $result['name'] ?> – Hanna Hair &amp; Nail" />
            </div>
          </div>

          <!-- Info Column -->
          <div class="sd-info" data-reveal="right">
            <h1 class="sd-title"><?= $result['name'] ?></h1>

            <div class="sd-price-row">
              <span class="sd-price-label">Giá:</span>
              <span class="sd-price-value"><?= number_format($result['price'], 0, ',', '.') ?>đ</span>
            </div>

            <hr class="sd-divider" />

            <div class="sd-desc-block">
              <h2 class="sd-desc-heading">Mô tả dịch vụ</h2>
              <p class="sd-desc-text"><?= $result['description'] ?></p>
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
                <li><a href="#sd-sec-1">1. <?= $result['name'] ?></a></li>
                <li><a href="#sd-sec-2">2. Chi tiết thực hiện tại Hanna</a></li>
              </ol>
            </div>
          </div>

          <!-- Collapsible Article Content -->
          <div class="sd-article-body" id="sdArticleBody">
            <section class="sd-article-section" id="sd-sec-1">
              <h3 class="sd-article-section__title"><?= $result['name'] ?></h3>
              <p class="sd-article-section__text"><?= $result['description'] ?></p>
              <figure class="sd-article-figure">
                <img src="<?= $result['main_image'] ?>" alt="<?= $result['name'] ?>"
                  data-lightbox="<?= $result['main_image'] ?>"
                  data-caption="<?= $result['name'] ?> – Hanna Hair &amp; Nail" />
              </figure>
            </section>

            <section class="sd-article-section" id="sd-sec-2">
              <h3 class="sd-article-section__title">Chi tiết thực hiện tại Hanna</h3>
              <p class="sd-article-section__text"><?= $result['content'] ?></p>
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

    <!-- ====================================================================
         4. ĐẶT LỊCH — HẸN LỊCH CÙNG HANNA (Shared Booking Component)
         ==================================================================== -->
    <section class="booking-section sd-booking-section" id="dat-lich">
      <div class="container hanna-container">
        <div class="row g-3 align-items-stretch">
          <!-- Left Visual Card -->
          <div class="col-lg-6">
            <div class="booking-visual-card">
              <img class="booking-visual-card__img" src="/public/assets/images/booking-nail.png"
                alt="Đặt lịch làm đẹp cùng Hanna" />
              <div class="booking-visual-card__caption">
                <h3>Đặt lịch làm đẹp cùng <em>Hanna</em></h3>
                <p>Hãy để Hanna chăm chút vẻ đẹp của bạn bằng sự tinh tế và tận tâm. Đặt lịch ngay để trải nghiệm dịch
                  vụ làm đẹp trọn vẹn.</p>
              </div>
            </div>
          </div>

          <!-- Right Booking Form -->
          <div class="col-lg-6">
            <div class="booking-form-card">
              <img class="booking-form-card__pattern" src="/public/assets/images/booking-pattern.png" alt=""
                aria-hidden="true" />
              <div class="booking-form-card__inner">
                <h2 class="booking-form-title">
                  Hẹn lịch cùng <span class="text-accent-italic">Hanna</span>
                </h2>
                <p class="booking-form-subtitle">Chạm đến vẻ đẹp, tự tin tỏa sáng.</p>

                <form id="bookingForm" novalidate>
                  <div class="row g-3">
                    <div class="col-sm-6">
                      <label class="form-label booking-label" for="bkName">Họ và tên</label>
                      <input type="text" class="form-control booking-input" id="bkName" name="fullname"
                        placeholder="Nhập họ và tên" required />
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label booking-label" for="bkPhone">Số điện thoại</label>
                      <input type="tel" class="form-control booking-input" id="bkPhone" name="phone"
                        placeholder="Nhập số điện thoại" required pattern="(0|\+84)(3|5|7|8|9)[0-9]{8}"
                        maxlength="10" />
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label booking-label" for="bkEmail">Email</label>
                      <input type="email" class="form-control booking-input" id="bkEmail" name="email"
                        placeholder="Nhập địa chỉ email" required />
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label booking-label" for="bkService">Dịch vụ quan tâm</label>
                      <select class="form-select booking-select" id="bkService" name="service" required>
                        <button>
                          <selectedcontent></selectedcontent>
                        </button>
                        <option value="" selected disabled>Lựa chọn dịch vụ</option>
                        <option value="hair">Hair – Cắt, uốn, nhuộm &amp; phục hồi tóc</option>
                        <option value="nails">Nails – Sơn gel &amp; nail nghệ thuật</option>
                        <option value="spa">Spa – Gội đầu dưỡng sinh &amp; massage</option>
                        <option value="combo">Combo làm đẹp trọn gói</option>
                      </select>
                    </div>
                    <div class="col-12">
                      <label class="form-label booking-label" for="bkNote">Nội dung</label>
                      <textarea class="form-control booking-textarea" id="bkNote" name="note" rows="3"
                        placeholder="Chia sẻ mong muốn làm đẹp của bạn..."></textarea>
                    </div>
                    <div class="col-12 mt-3">
                      <button type="submit" class="btn-booking-submit">
                        <span>Đặt lịch ngay</span>
                        <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                      </button>
                    </div>
                  </div>
                </form>

                <div class="booking-feedback" id="bookingFeedback" role="status" aria-live="polite"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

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
          <?php foreach ($result['relatedServices'] as $related): ?>
            <article class="service-card" data-reveal="up">
              <div class="service-card__frame">
                <div class="service-card__img-box">
                  <img src="<?= $related['main_image'] ?>" alt="<?= $related['name'] ?>" />
                </div>
              </div>
              <h3 class="service-card__name"><?= $related['name'] ?></h3>
              <p class="service-card__price"><?= number_format($related['price'], 0, ',', '.') ?>đ</p>
              <a class="service-card__link" href="/index.php/service-detail?name=<?= urlencode($related['name']) ?>">
                <span>Xem chi tiết</span>
                <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18" height="14" />
                <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18" height="14" />
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <!-- ======================================================================
       FOOTER (Shared component loaded from footer.html)
       ====================================================================== -->
  <div id="footer-include" data-include="/views/layouts/footer.html" data-selector="footer"></div>

  <!-- ======================================================================
       LIGHTBOX MODAL (Zoomable Gallery Inspection)
       ====================================================================== -->
  <div class="modal fade hanna-lightbox" id="imageLightbox" tabindex="-1" aria-labelledby="lightboxTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-0 pb-1">
          <h5 class="modal-title text-white fw-semibold" id="lightboxTitle" style="font-family: var(--font-serif);">
            Hanna Hair &amp; Nail
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <div class="lightbox-stage" id="lightboxStage">
            <img id="lightboxImg" src="" alt="" />
          </div>
          <p class="lightbox-caption" id="lightboxCaption"></p>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery 3.7.1 -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Main Interactions & Partials Loader (jQuery) -->
  <script src="/public/js/main.js"></script>
</body>

</html>