<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hanna Hair &amp; Nail – Nghệ thuật làm đẹp Hair, Nails &amp; Spa</title>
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

<body id="top">

  <!-- ======================================================================
       HEADER (Shared component loaded from header.html)
       ====================================================================== -->
  <div id="header-include" class="sticky-top" data-include="/views/layouts/header.php" data-selector="header"
    data-active-nav="home">
  </div>

  <main>
    <!-- ====================================================================
         1. HERO BANNER
         ==================================================================== -->
    <section class="hero-section" id="hero">
      <div class="hero-stage">
        <!-- Decorative horizontal hairline -->
        <div class="hero-horiz-line" aria-hidden="true">
          <img src="/public/assets/icons/hero-line.svg" alt="" />
        </div>

        <!-- Left Heading: Nâng tầm VẺ ĐẸP -->
        <div class="hero-left-heading">
          <p class="hero-nang-tam">Nâng tầm</p>
          <div class="hero-ve-dep-row">
            <img class="hero-sparkle" src="/public/assets/icons/star-sparkle.svg" alt="" width="30" height="30" />
            <h1 class="hero-ve-dep">Vẻ đẹp</h1>
          </div>
        </div>

        <!-- Left Bottom Visual: Haircare Products & Arch -->
        <div class="hero-left-visual" aria-hidden="true">
          <div class="hero-arch-down"></div>
          <img class="hero-flower-left" src="/public/assets/images/hero-flowers.png" alt="" />
          <img class="hero-flower-right" src="/public/assets/images/hero-flowers.png" alt="" />
          <div class="hero-products-wrap">
            <img src="/public/assets/images/hero-products.png" alt="Sản phẩm chăm sóc tóc Hanna" />
          </div>
          <div class="hero-sub-badge">
            <strong>Nghệ thuật làm đẹp</strong>
            <span>HAIR &amp; NAILS</span>
          </div>
        </div>

        <!-- Center Arch & Model -->
        <div class="hero-center">
          <div class="hero-center-arch" aria-hidden="true"></div>
          <img class="hero-model-img" src="/public/assets/images/hero-model.png"
            alt="Người mẫu tóc Hanna Hair &amp; Nail" />
        </div>

        <!-- Right Top Visual: Nail Polish, Curved Text & Lavender -->
        <div class="hero-right-visual" aria-hidden="true">
          <div class="hero-arch-up"></div>
          <svg class="hero-curved-text" viewBox="0 0 305 220" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <path id="heroArcPath" d="M 28,180 A 132,132 0 0,1 262,64" />
            </defs>
            <text fill="#D3B479" font-family="Be Vietnam Pro, sans-serif" font-size="13" font-weight="500"
              letter-spacing="1.2">
              <textPath href="#heroArcPath" startOffset="4%">TINH TẾ TRONG TỪNG ĐƯỜNG NÉT</textPath>
            </text>
          </svg>
          <img class="hero-glow" src="/public/assets/icons/hero-glow.svg" alt="" />
          <div class="hero-nail-polish-wrap">
            <img src="/public/assets/images/hero-nail-polish.png" alt="Sơn móng tay nghệ thuật" />
          </div>
          <div class="hero-lavender-wrap">
            <div class="hero-lavender-masked">
              <img src="/public/assets/images/hero-lavender-drops.png" alt="" />
            </div>
          </div>
          <div class="hero-drops-wrap">
            <img src="/public/assets/images/hero-lavender-drops.png" alt="" />
          </div>
        </div>

        <!-- Right Heading: TỎA SÁNG Chất riêng -->
        <div class="hero-right-heading">
          <p class="hero-toa-sang">Tỏa sáng</p>
          <div class="hero-chat-rieng-row">
            <span class="hero-chat-rieng">Chất riêng</span>
            <span class="hero-chat-line" aria-hidden="true"></span>
          </div>
        </div>

        <!-- Bottom White Wave & Scroll Circle CTA -->
        <div class="hero-bottom-wave" aria-hidden="true">
          <img src="/public/assets/icons/hero-wave.svg" alt="" />
        </div>
        <a class="hero-scroll-btn" href="#gioi-thieu" aria-label="Khám phá về Hanna">
          <img class="circle-bg" src="/public/assets/icons/hero-circle-btn.svg" alt="" width="90" height="90" />
          <img class="circle-arrow" src="/public/assets/icons/hero-arrow-tr.svg" alt="" width="24" height="24" />
        </a>
      </div>
    </section>

    <!-- ====================================================================
         2. ABOUT / VỀ HANNA + MARQUEE (Loaded dynamically from about.html; inline fallback for file://)
         ==================================================================== -->
    <div id="about-include" data-include="/views/about.php" data-selector="section#gioi-thieu">
      <section class="about-section" id="gioi-thieu">
        <div class="about-wave-line" aria-hidden="true">
          <img src="/public/assets/icons/about-wave-line.svg" alt="" />
        </div>

        <div class="container hanna-container about-content-wrap">
          <div class="row align-items-center gy-5">
            <!-- Left Visual -->
            <div class="col-lg-6">
              <div class="about-media-box">
                <div class="about-oval-stack">
                  <div class="about-oval-photo-stack">
                    <img class="about-oval-border" src="/public/assets/icons/about-oval-border.svg" alt="" />
                    <img class="about-oval-photo" src="/public/assets/images/about-hand.png"
                      alt="Chăm sóc móng tinh tế tại Hanna" />
                  </div>
                  <img class="about-oval-text" src="/public/assets/icons/about-oval-text.svg" alt="" width="460"
                    height="250" />
                </div>
                <div class="about-badge" aria-hidden="true">
                  <img class="about-badge-ring" src="/public/assets/icons/about-badge-circle.svg" alt="" width="96"
                    height="96" />
                  <img class="about-badge-star" src="/public/assets/icons/about-sparkle.svg" alt="" width="20"
                    height="20" />
                </div>
              </div>
            </div>

            <!-- Right Story -->
            <div class="col-lg-6">
              <div class="about-text-block">
                <div class="section-heading">
                  <span class="section-eyebrow">Về Hanna</span>
                  <h2 class="section-title">
                    Tinh tế từng đường nét, <span class="text-accent-italic">cuốn hút</span> mọi ánh nhìn
                  </h2>
                </div>
                <div class="about-desc">
                  <p class="mb-3">
                    Hanna là điểm đến chăm sóc sắc đẹp và thư giãn với các dịch vụ làm móng, chăm sóc tóc và gội đầu
                    dưỡng
                    sinh. Hướng đến vẻ đẹp tự nhiên và sự tinh tế, Hanna mang đến không gian nhẹ nhàng, thanh lịch, nơi
                    mỗi khách hàng được chăm sóc và nâng niu trong từng khoảnh khắc.
                  </p>
                  <p class="mb-0">
                    Với sự tận tâm và chỉn chu trong từng dịch vụ, Hanna mong muốn giúp bạn thêm tự tin, rạng rỡ và tìm
                    lại sự cân bằng giữa nhịp sống hiện đại.
                  </p>
                </div>
                <a class="btn-hanna-pill" href="/views/introduce.php">
                  <span class="btn-hanna-pill__inner">
                    <span>Xem thêm về HANNA</span>
                    <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Infinite Marquee Bar -->
        <div class="marquee-bar" aria-label="Danh mục dịch vụ Hanna">
          <div class="marquee-track">
            <span class="marquee-item">Tạo kiểu tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Thiết kế móng</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Nhuộm tóc thời trang</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Sơn gel nghệ thuật</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Phục hồi tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Gội đầu dưỡng sinh</span><span class="marquee-dot">&middot;</span>
            <!-- Duplicate for seamless loop -->
            <span class="marquee-item">Tạo kiểu tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Thiết kế móng</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Nhuộm tóc thời trang</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Sơn gel nghệ thuật</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Phục hồi tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Gội đầu dưỡng sinh</span><span class="marquee-dot">&middot;</span>
          </div>
        </div>
      </section>
    </div>

    <!-- ====================================================================
         3. DỊCH VỤ NỔI BẬT (Featured Services)
         ==================================================================== -->
    <section class="featured-section" id="dich-vu-noi-bat">
      <div class="container hanna-container hanna-container--1240">
        <div class="section-heading">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">Dịch vụ <span class="text-accent-italic">nổi bật</span></h2>
          <p class="section-subtitle">Nâng niu vẻ đẹp, tận hưởng phút giây thư giãn tại Hanna</p>
        </div>

        <div class="featured-slider-outer" data-card-group="featured">
          <button type="button" class="btn-circle-nav featured-nav-prev" data-action="prev" aria-label="Dịch vụ trước">
            <img src="/public/assets/icons/nav-prev.svg" alt="" width="40" height="40" />
          </button>

          <div class="featured-track-viewport">
            <div class="slider-edge-fade-left" aria-hidden="true"></div>
            <div class="slider-edge-fade-right" aria-hidden="true"></div>

            <div class="row g-4 px-lg-3">
              <div class="col-lg-3 col-sm-6">
                <article class="featured-card" data-featured-index="0">
                  <div class="featured-card__img-wrap">
                    <img src="/public/assets/images/featured-1.png" alt="Cắt tạo kiểu layer nữ" />
                  </div>
                  <div class="featured-card__action" aria-hidden="true">
                    <img class="action-ring" src="/public/assets/images/featured-btn-ring.png" alt="" />
                    <img class="action-bg" src="/public/assets/icons/featured-btn-bg.svg" alt="" />
                    <img class="action-arrow" src="/public/assets/icons/featured-arrow-tr.svg" alt="" />
                  </div>
                  <div class="featured-card__body">
                    <h3 class="featured-card__title">Cắt tạo kiểu &amp; sấy phồng</h3>
                    <p class="featured-card__price">250.000đ</p>
                  </div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="featured-card is-active" data-featured-index="1">
                  <div class="featured-card__img-wrap">
                    <img src="/public/assets/images/featured-2.png" alt="Sơn gel bền đẹp, lên màu" />
                  </div>
                  <div class="featured-card__action" aria-hidden="true">
                    <img class="action-ring" src="/public/assets/images/featured-btn-ring.png" alt="" />
                    <img class="action-bg" src="/public/assets/icons/featured-btn-bg.svg" alt="" />
                    <img class="action-arrow" src="/public/assets/icons/featured-arrow-tr.svg" alt="" />
                  </div>
                  <div class="featured-card__body">
                    <h3 class="featured-card__title">Sơn gel bền đẹp, lên màu</h3>
                    <p class="featured-card__price">250.000đ</p>
                  </div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="featured-card" data-featured-index="2">
                  <div class="featured-card__img-wrap">
                    <img src="/public/assets/images/featured-3.png" alt="Gội đầu thảo dược dưỡng sinh" />
                  </div>
                  <div class="featured-card__action" aria-hidden="true">
                    <img class="action-ring" src="/public/assets/images/featured-btn-ring.png" alt="" />
                    <img class="action-bg" src="/public/assets/icons/featured-btn-bg.svg" alt="" />
                    <img class="action-arrow" src="/public/assets/icons/featured-arrow-tr.svg" alt="" />
                  </div>
                  <div class="featured-card__body">
                    <h3 class="featured-card__title">Gội đầu dưỡng sinh thảo dược</h3>
                    <p class="featured-card__price">250.000đ</p>
                  </div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="featured-card" data-featured-index="3">
                  <div class="featured-card__img-wrap">
                    <img src="/public/assets/images/featured-4.png" alt="Massage thư giãn cổ vai gáy" />
                  </div>
                  <div class="featured-card__action" aria-hidden="true">
                    <img class="action-ring" src="/public/assets/images/featured-btn-ring.png" alt="" />
                    <img class="action-bg" src="/public/assets/icons/featured-btn-bg.svg" alt="" />
                    <img class="action-arrow" src="/public/assets/icons/featured-arrow-tr.svg" alt="" />
                  </div>
                  <div class="featured-card__body">
                    <h3 class="featured-card__title">Thư giãn cổ vai gáy chuyên sâu</h3>
                    <p class="featured-card__price">250.000đ</p>
                  </div>
                </article>
              </div>
            </div>
          </div>

          <button type="button" class="btn-circle-nav btn-circle-nav--flip featured-nav-next" data-action="next"
            aria-label="Dịch vụ tiếp theo">
            <img src="/public/assets/icons/nav-next.svg" alt="" width="40" height="40" />
          </button>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         4. BẢNG GIÁ DỊCH VỤ (Pricing Menus)
         ==================================================================== -->
    <section class="pricing-section" id="bang-gia">
      <div class="pricing-section__bg" aria-hidden="true">
        <img src="/public/assets/images/pricing-bg.png" alt="" />
      </div>

      <div class="container hanna-container">
        <div class="section-heading mb-4">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">Bảng giá <span class="text-accent-italic">dịch vụ</span></h2>
          <p class="section-subtitle">Lựa chọn dịch vụ làm đẹp phù hợp với phong cách của bạn</p>
        </div>

        <div class="pricing-slider-outer" id="pricingSlider">
          <button type="button" class="btn-circle-nav pricing-nav-prev" id="pricingPrevBtn" aria-label="Bảng giá trước">
            <img src="/public/assets/icons/nav-prev.svg" alt="" width="40" height="40" />
          </button>

          <div class="pricing-slider-viewport">
            <div class="row g-4" id="pricingGrid">
              <div class="col-md-4">
                <div class="pricing-card" data-pricing-idx="0"
                  data-lightbox-src="/public/assets/images/pricing-menu-1.png"
                  data-lightbox-title="Bảng giá dịch vụ Tóc" data-lightbox-zoom="true">
                  <div class="pricing-card__viewport pricing-card__viewport--left">
                    <img src="/public/assets/images/pricing-menu-1.png" alt="Bảng giá dịch vụ Tóc Nữ - Tóc Nam" />
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="pricing-card" data-pricing-idx="1"
                  data-lightbox-src="/public/assets/images/pricing-menu-1.png" data-lightbox-title="Hair Services Menu"
                  data-lightbox-zoom="true">
                  <div class="pricing-card__viewport pricing-card__viewport--right">
                    <img src="/public/assets/images/pricing-menu-1.png"
                      alt="Women &amp; Men Hair Services Price List" />
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="pricing-card" data-pricing-idx="2"
                  data-lightbox-src="/public/assets/images/pricing-menu-3.png"
                  data-lightbox-title="Bảng giá Chăm sóc Móng &amp; Spa" data-lightbox-zoom="true">
                  <div class="pricing-card__viewport pricing-card__viewport--center">
                    <img src="/public/assets/images/pricing-menu-3.png"
                      alt="Bảng giá Chăm sóc Móng &amp; Gội đầu dưỡng sinh" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <button type="button" class="btn-circle-nav btn-circle-nav--flip pricing-nav-next" id="pricingNextBtn"
            aria-label="Bảng giá tiếp theo">
            <img src="/public/assets/icons/nav-next.svg" alt="" width="40" height="40" />
          </button>
        </div>

        <div class="pricing-progress" aria-hidden="true">
          <div class="pricing-progress__bar" id="pricingProgressBar"></div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         5. DANH MỤC DỊCH VỤ: HAIR / NAILS / SPA
         ==================================================================== -->
    <!-- 5A. HAIR -->
    <section class="category-band" id="hair" data-service-slider="hair">
      <div class="container hanna-container">
        <div class="row g-4 align-items-start">
          <div class="col-lg-3">
            <div class="category-info">
              <h2 class="category-info__title">Hair</h2>
              <p class="category-info__desc">Chăm sóc và tạo kiểu tóc, tôn lên vẻ đẹp và phong cách riêng</p>
              <div class="category-info__controls">
                <button type="button" class="btn-circle-nav" data-action="prev" aria-label="Dịch vụ Hair trước">
                  <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
                </button>
                <button type="button" class="btn-circle-nav btn-circle-nav--flip" data-action="next"
                  aria-label="Dịch vụ Hair tiếp theo">
                  <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
                </button>
              </div>
              <a class="btn-hanna-pill" href="/views/service/services.php">
                <span class="btn-hanna-pill__inner">
                  <span>Xem tất cả</span>
                  <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                </span>
              </a>
            </div>
          </div>

          <div class="col-lg-9">
            <div class="category-slider-outer">
              <button type="button" class="btn-circle-nav category-nav-prev" data-action="prev"
                aria-label="Dịch vụ Hair trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <div class="category-cards-wrap">
                <div class="slider-edge-fade-left" aria-hidden="true"></div>
                <div class="slider-edge-fade-right" aria-hidden="true"></div>
                <div class="row g-3">

                  <div class="col-md-4">
                    <article class="service-card" data-idx="0">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/hair-1.png" alt="Uốn sóng lơi Hàn Quốc" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Uốn sóng lơi mềm mượt</h3>
                      <p class="service-card__price">450.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card is-active" data-idx="1">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/hair-2.png" alt="Cắt layer &amp; nhuộm thời trang" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Cắt layer &amp; nhuộm bền màu</h3>
                      <p class="service-card__price">350.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card" data-idx="2">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/hair-3.png" alt="Phục hồi tóc keratin chuyên sâu" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Phục hồi keratin bóng mượt</h3>
                      <p class="service-card__price">300.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>
                </div>
              </div>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip category-nav-next" data-action="next"
                aria-label="Dịch vụ Hair tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5B. NAILS (Cream Background, Mirrored Layout) -->
    <section class="category-band category-band--cream" id="nails" data-service-slider="nails">
      <div class="container hanna-container">
        <div class="row g-4 align-items-start">
          <div class="col-lg-3 order-lg-2">
            <div class="category-info">
              <h2 class="category-info__title">Nails</h2>
              <p class="category-info__desc">Chăm sóc và làm đẹp móng, tôn lên nét tinh tế và phong cách riêng</p>
              <div class="category-info__controls">
                <button type="button" class="btn-circle-nav" data-action="prev" aria-label="Dịch vụ Nails trước">
                  <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
                </button>
                <button type="button" class="btn-circle-nav btn-circle-nav--flip" data-action="next"
                  aria-label="Dịch vụ Nails tiếp theo">
                  <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
                </button>
              </div>
              <a class="btn-hanna-pill" href="#dat-lich">
                <span class="btn-hanna-pill__inner">
                  <span>Xem tất cả</span>
                  <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                </span>
              </a>
            </div>
          </div>

          <div class="col-lg-9 order-lg-1">
            <div class="category-slider-outer">
              <button type="button" class="btn-circle-nav category-nav-prev" data-action="prev"
                aria-label="Dịch vụ Nails trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <div class="category-cards-wrap">
                <div class="slider-edge-fade-left slider-edge-fade-left--cream" aria-hidden="true"></div>
                <div class="slider-edge-fade-right slider-edge-fade-right--cream" aria-hidden="true"></div>
                <div class="row g-3">
                  <div class="col-md-4">
                    <article class="service-card" data-idx="0">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/nails-1.png" alt="Sơn gel pastel nhẹ nhàng" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Sơn gel pastel thanh lịch</h3>
                      <p class="service-card__price">220.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card is-active" data-idx="1">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/nails-2.png" alt="Sơn gel bền đẹp, lên màu" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Sơn gel bền đẹp, lên màu</h3>
                      <p class="service-card__price">250.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card" data-idx="2">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/nails-3.png" alt="Nail vẽ hoa nghệ thuật" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Thiết kế nail nghệ thuật</h3>
                      <p class="service-card__price">320.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>
                </div>
              </div>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip category-nav-next" data-action="next"
                aria-label="Dịch vụ Nails tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5C. SPA -->
    <section class="category-band" id="spa" data-service-slider="spa">
      <div class="container hanna-container">
        <div class="row g-4 align-items-start">
          <div class="col-lg-3">
            <div class="category-info">
              <h2 class="category-info__title">Spa</h2>
              <p class="category-info__desc">Gội đầu dưỡng sinh, thư giãn cơ thể và tái tạo năng lượng.</p>
              <div class="category-info__controls">
                <button type="button" class="btn-circle-nav" data-action="prev" aria-label="Dịch vụ Spa trước">
                  <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
                </button>
                <button type="button" class="btn-circle-nav btn-circle-nav--flip" data-action="next"
                  aria-label="Dịch vụ Spa tiếp theo">
                  <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
                </button>
              </div>
              <a class="btn-hanna-pill" href="#dat-lich">
                <span class="btn-hanna-pill__inner">
                  <span>Xem tất cả</span>
                  <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                </span>
              </a>
            </div>
          </div>

          <div class="col-lg-9">
            <div class="category-slider-outer">
              <button type="button" class="btn-circle-nav category-nav-prev" data-action="prev"
                aria-label="Dịch vụ Spa trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <div class="category-cards-wrap">
                <div class="slider-edge-fade-left" aria-hidden="true"></div>
                <div class="slider-edge-fade-right" aria-hidden="true"></div>
                <div class="row g-3">
                  <div class="col-md-4">
                    <article class="service-card" data-idx="0">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/spa-1.png" alt="Gội đầu dưỡng sinh thảo mộc" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Gội đầu dưỡng sinh thảo mộc</h3>
                      <p class="service-card__price">250.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card is-active" data-idx="1">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/spa-2.png" alt="Massage bấm huyệt cổ vai gáy" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Massage cổ vai gáy thư giãn</h3>
                      <p class="service-card__price">280.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>

                  <div class="col-md-4">
                    <article class="service-card" data-idx="2">
                      <div class="service-card__frame">
                        <div class="service-card__img-box">
                          <img src="/public/assets/images/spa-3.png" alt="Combo dưỡng sinh &amp; đắp mặt nạ" />
                        </div>
                      </div>
                      <h3 class="service-card__name">Combo dưỡng sinh tái tạo</h3>
                      <p class="service-card__price">350.000đ</p>
                      <a class="service-card__link" href="/index.php/service-detail">
                        <span>Xem chi tiết</span>
                        <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                          height="14" />
                        <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                          height="14" />
                      </a>
                    </article>
                  </div>
                </div>
              </div>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip category-nav-next" data-action="next"
                aria-label="Dịch vụ Spa tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         6. QUOTE BANNER
         ==================================================================== -->
    <section class="quote-banner" aria-label="Thông điệp thương hiệu">
      <img class="quote-banner__bg" src="/public/assets/images/quote-bg.png" alt="" />
      <div class="quote-banner__content">
        <p class="quote-banner__line">
          <span class="quote-gold-highlight">Vẻ đẹp</span> không chỉ là diện mạo
        </p>
        <p class="quote-banner__line">
          mà còn là cách bạn <span class="quote-gold-highlight">tỏa sáng</span> theo chất riêng
        </p>
      </div>
    </section>

    <!-- ====================================================================
         7. ALBUM ẢNH (7-photo Asymmetrical Mosaic)
         ==================================================================== -->
    <section class="album-section" id="album">
      <div class="container hanna-container">
        <div class="section-heading">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">Album <span class="text-accent-italic">ảnh</span></h2>
          <p class="section-subtitle">Khám phá những khoảnh khắc đẹp và dấu ấn Hanna</p>
        </div>

        <div class="album-mosaic">
          <!-- Left 3 Photos -->
          <div class="album-left-cluster">
            <div class="album-left-top">
              <div class="album-photo album-photo--l1" data-lightbox-src="/public/assets/images/album-left-1.png"
                data-lightbox-title="Không gian làm đẹp Hanna">
                <img src="/public/assets/images/album-left-1.png" alt="Không gian làm đẹp tại Hanna" />
              </div>
              <div class="album-photo album-photo--l2" data-lightbox-src="/public/assets/images/album-left-2.png"
                data-lightbox-title="Khu vực chăm sóc tóc Hanna">
                <img src="/public/assets/images/album-left-2.png" alt="Khu vực làm tóc hiện đại Hanna" />
              </div>
            </div>
            <div class="album-photo album-photo--l3" data-lightbox-src="/public/assets/images/album-left-3.png"
              data-lightbox-title="Đội ngũ chuyên viên tận tâm">
              <img src="/public/assets/images/album-left-3.png" alt="Đội ngũ nhân viên Hanna" />
            </div>
          </div>

          <!-- Center Large Photo -->
          <div class="album-photo album-photo--center" data-lightbox-src="/public/assets/images/album-center.png"
            data-lightbox-title="Toàn cảnh không gian Hanna Hair &amp; Nail">
            <img src="/public/assets/images/album-center.png" alt="Toàn cảnh salon Hanna Hair &amp; Nail" />
          </div>

          <!-- Right 3 Photos -->
          <div class="album-right-cluster">
            <div class="album-photo album-photo--r1" data-lightbox-src="/public/assets/images/album-right-1.png"
              data-lightbox-title="Khoảnh khắc thư giãn tại Hanna">
              <img src="/public/assets/images/album-right-1.png" alt="Khách hàng trải nghiệm tại Hanna" />
            </div>
            <div class="album-right-bottom">
              <div class="album-photo album-photo--r2" data-lightbox-src="/public/assets/images/album-right-2.png"
                data-lightbox-title="Khu vực làm Nails sang trọng">
                <img src="/public/assets/images/album-right-2.png" alt="Khu vực chăm sóc móng Hanna" />
              </div>
              <div class="album-photo album-photo--r3" data-lightbox-src="/public/assets/images/album-right-3.png"
                data-lightbox-title="Góc check-in nhẹ nhàng tại Hanna">
                <img src="/public/assets/images/album-right-3.png" alt="Góc không gian salon Hanna" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         8. CẢM NHẬN CỦA KHÁCH HÀNG (Testimonials)
         ==================================================================== -->
    <section class="testimonials-section" id="cam-nhan">
      <div class="container hanna-container">
        <div class="section-heading">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">Cảm nhận của <span class="text-accent-italic">khách hàng</span></h2>
          <p class="section-subtitle">Lắng nghe những chia sẻ và trải nghiệm của khách hàng tại Hanna</p>
        </div>

        <div class="row g-3 align-items-center testimonial-stage">
          <!-- Left Preview & Prev Button -->
          <div class="col-lg-2 col-xl-2">
            <div class="testimonial-side-col align-items-lg-end">
              <button type="button" class="btn-circle-nav" id="testimonialPrevBtn" aria-label="Cảm nhận trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <div class="testimonial-thumb" id="testimonialPrevThumb" title="Xem đánh giá trước">
                <img src="/public/assets/images/testimonial-prev.png" alt="Khách hàng trước" />
              </div>
            </div>
          </div>

          <!-- Center Active Testimonial -->
          <div class="col-lg-8 col-xl-8">
            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-stretch gap-4 px-lg-2">
              <div class="testimonial-main-portrait">
                <img id="testimonialMainImg" src="/public/assets/images/testimonial-main.png"
                  alt="Khách hàng Trần Ngọc Hân" />
              </div>
              <div class="testimonial-quote-box flex-grow-1">
                <div>
                  <img class="testimonial-stars" src="/public/assets/icons/stars-5.svg" alt="Đánh giá 5 sao" width="112"
                    height="20" />
                  <p class="testimonial-text" id="testimonialQuote">
                    “Mình rất hài lòng với kiểu tóc mới tại Hanna. Nhân viên tư vấn tận tâm, tạo kiểu phù hợp với khuôn
                    mặt, tóc mềm mượt và đẹp tự nhiên. Không gian cũng rất đẹp, mang lại cảm giác thoải mái khi làm
                    đẹp.”
                  </p>
                </div>
                <div class="testimonial-author">
                  <p class="testimonial-author__name" id="testimonialName">Trần Ngọc Hân</p>
                  <p class="testimonial-author__role" id="testimonialRole">Kinh doanh tự do</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Preview & Next Button -->
          <div class="col-lg-2 col-xl-2">
            <div class="testimonial-side-col align-items-lg-start">
              <div class="testimonial-thumb" id="testimonialNextThumb" title="Xem đánh giá tiếp theo">
                <img src="/public/assets/images/testimonial-next.png" alt="Khách hàng tiếp theo" />
              </div>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip" id="testimonialNextBtn"
                aria-label="Cảm nhận tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         9. TIN TỨC (News / Blog)
         ==================================================================== -->
    <section class="news-section" id="tin-tuc">
      <div class="container hanna-container">
        <div class="section-heading mb-4">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">Tin tức</h2>
          <p class="section-subtitle">Cập nhật xu hướng và bí quyết làm đẹp.</p>
        </div>

        <div class="news-slider-outer">
          <div class="position-relative news-slider-viewport">
            <div class="slider-edge-fade-left" aria-hidden="true"></div>
            <div class="slider-edge-fade-right" aria-hidden="true"></div>

            <div class="row g-3" id="newsGrid">
              <div class="col-lg-3 col-sm-6">
                <article class="news-card" data-news-idx="0">
                  <div class="news-card__img">
                    <img src="/public/assets/images/news-1.png"
                      alt="Những mẫu nail thanh lịch, sang trọng dành cho phái đẹp" />
                  </div>
                  <div class="news-card__meta">
                    <span class="news-card__date">25/11/2026</span>
                    <span class="news-card__sep" aria-hidden="true"></span>
                    <span class="news-card__tag">Xu hướng Nails</span>
                  </div>
                  <h3 class="news-card__title">Những mẫu nail thanh lịch, sang trọng dành cho phái đẹp</h3>
                  <div class="news-card__divider"></div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="news-card is-active" data-news-idx="1">
                  <div class="news-card__img">
                    <img src="/public/assets/images/news-2.png"
                      alt="Kiểu tóc layer bồng bềnh giúp nàng thăng hạng nhan sắc" />
                  </div>
                  <div class="news-card__meta">
                    <span class="news-card__date">23/11/2026</span>
                    <span class="news-card__sep" aria-hidden="true"></span>
                    <span class="news-card__tag">Xu hướng Hair</span>
                  </div>
                  <h3 class="news-card__title">Kiểu tóc layer bồng bềnh giúp nàng thăng hạng nhan sắc</h3>
                  <div class="news-card__divider"></div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="news-card" data-news-idx="2">
                  <div class="news-card__img">
                    <img src="/public/assets/images/news-3.png"
                      alt="Bí quyết chăm sóc móng chắc khỏe và giữ màu sơn lâu hơn" />
                  </div>
                  <div class="news-card__meta">
                    <span class="news-card__date">20/11/2026</span>
                    <span class="news-card__sep" aria-hidden="true"></span>
                    <span class="news-card__tag">Bí quyết làm đẹp</span>
                  </div>
                  <h3 class="news-card__title">Bí quyết chăm sóc móng chắc khỏe và giữ màu sơn lâu hơn</h3>
                  <div class="news-card__divider"></div>
                </article>
              </div>

              <div class="col-lg-3 col-sm-6">
                <article class="news-card" data-news-idx="3">
                  <div class="news-card__img">
                    <img src="/public/assets/images/news-4.png"
                      alt="Gội đầu dưỡng sinh – Tận hưởng phút giây thư giãn trọn vẹn" />
                  </div>
                  <div class="news-card__meta">
                    <span class="news-card__date">15/11/2026</span>
                    <span class="news-card__sep" aria-hidden="true"></span>
                    <span class="news-card__tag">Chăm sóc &amp; Thư giãn</span>
                  </div>
                  <h3 class="news-card__title">Gội đầu dưỡng sinh – Tận hưởng phút giây thư giãn trọn vẹn</h3>
                  <div class="news-card__divider"></div>
                </article>
              </div>
            </div>
          </div>

          <!-- Pagination Controls -->
          <div class="news-controls">
            <button type="button" class="btn-circle-nav" id="newsPrevBtn" aria-label="Bài viết trước">
              <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
            </button>
            <div class="news-dots" id="newsDots" role="tablist" aria-label="Chọn bài viết nổi bật">
              <button type="button" class="news-dot" data-dot="0" aria-label="Bài 1"></button>
              <button type="button" class="news-dot is-near" data-dot="1" aria-label="Bài 2"></button>
              <button type="button" class="news-dot is-active" data-dot="2" aria-label="Bài 3"></button>
              <button type="button" class="news-dot is-near" data-dot="3" aria-label="Bài 4"></button>
            </div>
            <button type="button" class="btn-circle-nav btn-circle-nav--flip" id="newsNextBtn"
              aria-label="Bài viết tiếp theo">
              <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         10. ĐẶT LỊCH — HẸN LỊCH CÙNG HANNA
         ==================================================================== -->
    <section class="booking-section" id="dat-lich">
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

                <div id="bookingFeedback" class="alert alert-success rounded-pill py-2 px-4 mt-3 mb-0 d-none small"
                  role="alert">
                  Cảm ơn bạn đã đặt lịch! Hanna sẽ liên hệ xác nhận trong thời gian sớm nhất.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         11. SEO INTRO TEXT & CTA
         ==================================================================== -->
    <section class="seo-intro-section">
      <div class="container hanna-container">
        <div class="seo-intro-box">
          <p class="seo-intro-text" id="seoIntroText">
            Hanna Hair &amp; Nail là điểm đến làm đẹp chuyên nghiệp với đa dạng dịch vụ chăm sóc móng, sơn gel, nail
            nghệ thuật, cắt tóc, uốn tóc, nhuộm tóc, phục hồi tóc và gội đầu dưỡng sinh. Với không gian sang trọng, đội
            ngũ nhân viên tận tâm và phong cách làm đẹp tinh tế, Hanna mang đến trải nghiệm chăm sóc sắc đẹp trọn vẹn,
            giúp khách hàng tự tin thể hiện cá tính, nâng tầm nhan sắc và tận hưởng những phút giây thư giãn.
          </p>
          <button type="button" class="btn-hanna-pill" id="seoToggleBtn" aria-expanded="false">
            <span class="btn-hanna-pill__inner">
              <span id="seoToggleLabel">Xem tất cả bài viết</span>
              <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
            </span>
          </button>
        </div>
      </div>
    </section>
  </main>

  <!-- ======================================================================
       FOOTER (Shared component loaded from footer.html)
       ====================================================================== -->
  <div id="footer-include" data-include="/views/layouts/footer.html" data-selector="footer"></div>

  <!-- Lightbox Modal (for Pricing Menus & Album Photos with Zoom & Pan) -->
  <div class="modal fade hanna-lightbox" id="hannaLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="modal-body">
          <div class="lightbox-stage" id="lightboxStage">
            <img id="lightboxImg" src="" alt="" draggable="false" />
          </div>
          <p id="lightboxCaption" class="lightbox-caption"></p>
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