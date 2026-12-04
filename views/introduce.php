<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Giới thiệu – Hanna Hair &amp; Nail</title>
  <meta name="description"
    content="Tìm hiểu về Hanna Hair &amp; Nail – tầm nhìn, sứ mệnh, giá trị cốt lõi, các cột mốc phát triển và đội ngũ chuyên viên làm đẹp tận tâm." />

  <!-- Google Fonts: Playfair Display, Be Vietnam Pro, Ballet & Pinyon Script -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Ballet:opsz@16..72&family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Pinyon+Script&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Custom Styles -->
  <link rel="stylesheet" href="/public/css/style.css" />
</head>

<body id="top" class="page-introduce">

  <!-- ======================================================================
       HEADER (Shared component loaded from header.html)
       ====================================================================== -->
  <div id="header-include" class="sticky-top" data-include="/views/layouts/header.php" data-selector="header"
    data-active-nav="introduce"></div>

  <main>
    <!-- ====================================================================
         1. INTRODUCE HERO BANNER
         ==================================================================== -->
    <section class="intro-hero" id="intro-hero" aria-label="Banner Giới thiệu Hanna">
      <img class="intro-hero__bg" src="/public/assets/images/intro-hero-bg.png" alt="Không gian và dụng cụ làm đẹp tại Hanna" />
      <div class="intro-hero__overlay" aria-hidden="true"></div>
      <div class="intro-hero__logo-wrap">
        <img class="intro-hero__logo" src="/public/assets/images/intro-hero-logo.png" alt="Hanna Hair &amp; Nail" width="535"
          height="185" />
      </div>
      <a class="hero-scroll-btn intro-hero__scroll-btn" href="#gioi-thieu" aria-label="Khám phá về Hanna">
        <img class="circle-bg" src="/public/assets/icons/hero-circle-btn.svg" alt="" width="90" height="90" />
        <img class="circle-arrow" src="/public/assets/icons/hero-arrow-tr.svg" alt="" width="24" height="24" />
      </a>
    </section>

    <!-- ====================================================================
         2. BREADCRUMB BAR (Trang chủ > Giới thiệu)
         ==================================================================== -->
    <nav class="intro-breadcrumb-bar" aria-label="Đường dẫn trang">
      <div class="container hanna-container">
        <ol class="intro-breadcrumb">
          <li><a href="/views/home/index.php">Trang chủ</a></li>
          <li class="intro-breadcrumb__sep" aria-hidden="true">&gt;</li>
          <li class="is-current" aria-current="page">Giới thiệu</li>
        </ol>
      </div>
    </nav>

    <!-- ====================================================================
         3. VỀ HANNA + MARQUEE (Shared partial from about.html)
         ==================================================================== -->
    <div id="about-include" data-include="/views/about.php" data-selector="section#gioi-thieu">
      <section class="about-section" id="gioi-thieu">
        <div class="about-wave-line" aria-hidden="true">
          <img src="/public/assets/icons/about-wave-line.svg" alt="" />
        </div>

        <div class="container hanna-container about-content-wrap">
          <div class="row align-items-center gy-5">
            <div class="col-lg-6">
              <div class="about-media-box">
                <div class="about-oval-stack">
                  <div class="about-oval-photo-stack">
                    <img class="about-oval-border" src="/public/assets/icons/about-oval-border.svg" alt="" />
                    <img class="about-oval-photo" src="/public/assets/images/about-hand.png"
                      alt="Chăm sóc móng tinh tế tại Hanna" />
                  </div>
                  <img class="about-oval-text" src="/public/assets/icons/about-oval-text.svg" alt="" width="460" height="250" />
                </div>
                <div class="about-badge" aria-hidden="true">
                  <img class="about-badge-ring" src="/public/assets/icons/about-badge-circle.svg" alt="" width="96"
                    height="96" />
                  <img class="about-badge-star" src="/public/assets/icons/about-sparkle.svg" alt="" width="20" height="20" />
                </div>
              </div>
            </div>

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
              </div>
            </div>
          </div>
        </div>

        <div class="marquee-bar" aria-label="Danh mục dịch vụ Hanna">
          <div class="marquee-track">
            <span class="marquee-item">Tạo kiểu tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Thiết kế móng</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Nhuộm tóc thời trang</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Sơn gel nghệ thuật</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Phục hồi tóc</span><span class="marquee-dot">&middot;</span>
            <span class="marquee-item">Gội đầu dưỡng sinh</span><span class="marquee-dot">&middot;</span>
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
         4. TẦM NHÌN & SỨ MỆNH (Bento Grid)
         ==================================================================== -->
    <section class="vision-mission-section" id="tam-nhin-su-menh">
      <div class="container hanna-container">
        <div class="vm-bento-grid">
          <!-- Row 1, Col 1-2: Hair Styling Showcase -->
          <div class="vm-photo-card vm-photo-card--wide" data-reveal="up">
            <img src="/public/assets/images/intro-vision-hair.png" alt="Các kiểu tóc uốn nhuộm thời trang tại Hanna" />
          </div>

          <!-- Row 1, Col 3: Tầm nhìn -->
          <article class="vm-green-card vm-green-card--vision" data-reveal="up">
            <img class="vm-green-card__bg" src="/public/assets/icons/intro-card-bg.svg" alt="" aria-hidden="true" />
            <div class="vm-green-card__content">
              <div class="vm-card-heading">
                <span class="vm-card-eyebrow">Hanna</span>
                <h2 class="vm-card-title">Tầm nhìn</h2>
              </div>
              <p class="vm-card-desc">
                HANNA hướng đến trở thành thương hiệu chăm sóc sắc đẹp và thư giãn được khách hàng tin yêu, lựa chọn.
                Không ngừng nâng cao chất lượng dịch vụ, cập nhật xu hướng làm đẹp hiện đại và hoàn thiện trải nghiệm
                khách hàng, HANNA mong muốn xây dựng một không gian làm đẹp tinh tế.
              </p>
            </div>
          </article>

          <!-- Row 2, Col 1: Sứ mệnh -->
          <article class="vm-green-card vm-green-card--mission" data-reveal="up">
            <img class="vm-green-card__bg" src="/public/assets/icons/intro-card-bg.svg" alt="" aria-hidden="true" />
            <div class="vm-green-card__content">
              <div class="vm-card-heading">
                <span class="vm-card-eyebrow">Hanna</span>
                <h2 class="vm-card-title">Sứ mệnh</h2>
              </div>
              <p class="vm-card-desc">
                Mang trong mình sứ mệnh chăm sóc vẻ đẹp bên ngoài và nuôi dưỡng sự thư thái từ bên trong. Thông qua các
                dịch vụ làm nail, tạo kiểu tóc và massage cổ vai gáy, HANNA mang đến những trải nghiệm làm đẹp chỉn chu,
                những phút giây thư giãn trọn vẹn, giúp khách hàng tìm lại sự cân bằng.
              </p>
            </div>
          </article>

          <!-- Row 2, Col 2: Nails Art Photo -->
          <div class="vm-photo-card vm-photo-card--nails" data-reveal="up">
            <img src="/public/assets/images/intro-mission-nails.png" alt="Thiết kế nail nghệ thuật tinh tế tại Hanna" />
          </div>

          <!-- Row 2, Col 3: Nail Polish Bottles Photo -->
          <div class="vm-photo-card vm-photo-card--polish" data-reveal="up">
            <img src="/public/assets/images/intro-mission-polish.png" alt="Bộ màu sơn gel cao cấp tại Hanna" />
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         5. GIÁ TRỊ CỐT LÕI + BANNER HANNA HAIR & NAIL
         ==================================================================== -->
    <section class="core-values-section" id="gia-tri-cot-loi">
      <!-- Upper Band: Core Values Arch -->
      <div class="core-values-upper">
        <img class="core-values-upper__bg" src="/public/assets/images/intro-values-bg.png" alt="" aria-hidden="true" />

        <div class="core-values-stage">
          <!-- Decorative Concentric Arches & Top Half of Bridging Star -->
          <img class="cv-arc cv-arc--outer" src="/public/assets/icons/intro-arc-outer.svg" alt="" aria-hidden="true" />
          <img class="cv-arc cv-arc--mid" src="/public/assets/icons/intro-arc-mid.svg" alt="" aria-hidden="true" />
          <img class="cv-arc cv-arc--inner" src="/public/assets/icons/intro-arc-inner.svg" alt="" aria-hidden="true" />
          <img class="cv-star-bridge cv-star-bridge--top" src="/public/assets/icons/intro-star-top.svg" alt=""
            aria-hidden="true" />

          <!-- Section Heading -->
          <div class="cv-heading" data-reveal="up">
            <span class="cv-eyebrow">Hanna</span>
            <h2 class="cv-title">Giá trị cốt lõi</h2>
          </div>

          <!-- 4 Core Value Points -->
          <div class="cv-items-grid">
            <div class="cv-item cv-item--1" data-reveal="up">
              <div class="cv-item__badge">
                <img src="/public/assets/icons/intro-num-badge.svg" alt="" width="53" height="53" />
                <span>01</span>
              </div>
              <p class="cv-item__label">Tận tâm trong từng trải nghiệm</p>
            </div>

            <div class="cv-item cv-item--2" data-reveal="up">
              <div class="cv-item__badge">
                <img src="/public/assets/icons/intro-num-badge.svg" alt="" width="53" height="53" />
                <span>02</span>
              </div>
              <p class="cv-item__label">Chất lượng tạo nên niềm tin</p>
            </div>

            <div class="cv-item cv-item--3 cv-item--right" data-reveal="up">
              <p class="cv-item__label">Tinh tế trong từng chi tiết</p>
              <div class="cv-item__badge">
                <img src="/public/assets/icons/intro-num-badge.svg" alt="" width="53" height="53" />
                <span>03</span>
              </div>
            </div>

            <div class="cv-item cv-item--4 cv-item--right" data-reveal="up">
              <p class="cv-item__label">Không ngừng sáng tạo</p>
              <div class="cv-item__badge">
                <img src="/public/assets/icons/intro-num-badge.svg" alt="" width="53" height="53" />
                <span>04</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Lower Band: Spa Stones & Calligraphic Script -->
      <div class="core-values-lower">
        <img class="core-values-lower__bg" src="/public/assets/images/intro-spa-banner.png"
          alt="Không gian thư giãn spa tại Hanna Hair &amp; Nail" />

        <div class="core-values-lower__stage">
          <img class="cv-star-bridge cv-star-bridge--bottom" src="/public/assets/icons/intro-star-bottom.svg" alt=""
            aria-hidden="true" />
          <img class="cv-deco-star cv-deco-star--lg" src="/public/assets/icons/intro-star-deco-lg.svg" alt=""
            aria-hidden="true" />
          <img class="cv-deco-star cv-deco-star--md" src="/public/assets/icons/intro-star-deco-md.svg" alt=""
            aria-hidden="true" />
          <img class="cv-deco-star cv-deco-star--sm" src="/public/assets/icons/intro-star-deco-sm.svg" alt=""
            aria-hidden="true" />

          <p class="cv-lower-tagline" data-reveal="up">
            Hanna là điểm đến chăm sóc sắc đẹp và thư giãn với các dịch vụ làm móng, chăm sóc tóc và gội đầu dưỡng sinh.
          </p>

          <div class="cv-script-overlay" aria-hidden="true" data-reveal="zoom">
            <span class="cv-script-line cv-script-line--top"><span class="cv-script-cap">H</span>anna</span>
            <span class="cv-script-line cv-script-line--bottom">Hair &amp; Nail</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         6. NHỮNG CON SỐ ẤN TƯỢNG (Stats & Brand Banner)
         ==================================================================== -->
    <section class="stats-section" id="con-so-an-tuong">
      <div class="container hanna-container">
        <div class="section-heading" data-reveal="up">
          <span class="section-eyebrow">Hanna</span>
          <h2 class="section-title">
            Những con số <span class="text-accent-italic">ấn tượng</span>
          </h2>
          <p class="section-subtitle">
            Mỗi con số là một dấu ấn trên hành trình chăm sóc vẻ đẹp và nâng niu trải nghiệm khách hàng.
          </p>
        </div>

        <div class="stats-strip" data-reveal="up">
          <div class="stat-item">
            <span class="stat-item__num" data-count="3" data-pad="2">03</span>
            <div class="stat-item__meta">
              <strong class="stat-item__title">Năm kinh nghiệm</strong>
              <span class="stat-item__desc">Tận tâm chăm sóc sắc đẹp</span>
            </div>
          </div>

          <div class="stats-divider" aria-hidden="true"></div>

          <div class="stat-item">
            <span class="stat-item__num" data-count="1500">1500</span>
            <div class="stat-item__meta">
              <strong class="stat-item__title">Khách hàng tin chọn</strong>
              <span class="stat-item__desc">Lan tỏa vẻ đẹp và sự tự tin</span>
            </div>
          </div>

          <div class="stats-divider" aria-hidden="true"></div>

          <div class="stat-item">
            <span class="stat-item__num" data-count="98" data-suffix="%">98%</span>
            <div class="stat-item__meta">
              <strong class="stat-item__title">Khách hàng hài lòng</strong>
              <span class="stat-item__desc">Chỉn chu trong từng trải nghiệm</span>
            </div>
          </div>
        </div>

        <div class="stats-banner-card" data-reveal="zoom">
          <img class="stats-banner-card__bg" src="/public/assets/images/intro-stats-banner.png"
            alt="Không gian khăn ấm và nến thơm thư giãn tại Hanna" />
          <div class="stats-banner-card__logo">
            <img src="/public/assets/images/logo-hanna.png" alt="Hanna Hair &amp; Nail" />
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         7. CÁC CỘT MỐC ĐÁNG NHỚ (Interactive Timeline)
         ==================================================================== -->
    <section class="milestones-section" id="cot-moc-dang-nho">
      <div class="container hanna-container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-7">
            <div class="milestone-info-col" data-reveal="left">
              <div class="section-heading">
                <span class="section-eyebrow">Hanna</span>
                <h2 class="section-title">
                  Các cột mốc <span class="text-accent-italic">đáng nhớ</span>
                </h2>
                <p class="section-subtitle">
                  Hành trình từ niềm đam mê cái đẹp đến khát vọng nâng niu vẻ đẹp của mỗi khách hàng.
                </p>
              </div>

              <div class="milestone-active-detail" id="milestoneActiveDetail">
                <span class="milestone-active-year" id="milestoneYear">2025</span>
                <p class="milestone-active-text" id="milestoneDesc">
                  Trên hành trình phát triển, HANNA luôn lấy sự hài lòng của khách hàng làm động lực, lấy chất lượng
                  dịch vụ làm nền tảng và sự tận tâm làm kim chỉ nam. Mỗi ngày là một cơ hội để HANNA hoàn thiện mình,
                  lan tỏa những giá trị tích cực và đồng hành cùng khách hàng trên hành trình khám phá vẻ đẹp riêng biệt
                  của bản thân.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="milestone-photo-card" data-reveal="right">
              <img id="milestoneImg" src="/public/assets/images/intro-milestone-2025.png"
                alt="Không gian salon Hanna Hair &amp; Nail năm 2025" />
            </div>
          </div>
        </div>

        <!-- Horizontal Interactive Timeline -->
        <div class="milestone-timeline" role="tablist" aria-label="Chọn năm cột mốc" data-reveal="up">
          <div class="milestone-timeline__line" aria-hidden="true"></div>

          <button type="button" class="milestone-node" data-year="2026" role="tab" aria-selected="false">
            <span class="milestone-node__year">2026</span>
            <span class="milestone-node__marker">
              <img class="marker-sm" src="/public/assets/icons/intro-diamond-sm.svg" alt="" width="14" height="14" />
              <img class="marker-lg" src="/public/assets/icons/intro-diamond-active.svg" alt="" width="51" height="51" />
            </span>
          </button>

          <button type="button" class="milestone-node is-active" data-year="2025" role="tab" aria-selected="true">
            <span class="milestone-node__year">2025</span>
            <span class="milestone-node__marker">
              <img class="marker-sm" src="/public/assets/icons/intro-diamond-sm.svg" alt="" width="14" height="14" />
              <img class="marker-lg" src="/public/assets/icons/intro-diamond-active.svg" alt="" width="51" height="51" />
            </span>
          </button>

          <button type="button" class="milestone-node" data-year="2024" role="tab" aria-selected="false">
            <span class="milestone-node__year">2024</span>
            <span class="milestone-node__marker">
              <img class="marker-sm" src="/public/assets/icons/intro-diamond-sm.svg" alt="" width="14" height="14" />
              <img class="marker-lg" src="/public/assets/icons/intro-diamond-active.svg" alt="" width="51" height="51" />
            </span>
          </button>

          <button type="button" class="milestone-node" data-year="2023" role="tab" aria-selected="false">
            <span class="milestone-node__year">2023</span>
            <span class="milestone-node__marker">
              <img class="marker-sm" src="/public/assets/icons/intro-diamond-sm.svg" alt="" width="14" height="14" />
              <img class="marker-lg" src="/public/assets/icons/intro-diamond-active.svg" alt="" width="51" height="51" />
            </span>
          </button>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         8. ĐỘI NGŨ (Team Pill Carousel - Powered by createInfiniteSlider)
         ==================================================================== -->
    <section class="team-section" id="doi-ngu">
      <div class="container hanna-container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-3">
            <div class="team-info" data-reveal="left">
              <div class="section-heading">
                <span class="section-eyebrow">Hanna</span>
                <h2 class="section-title">Đội ngũ</h2>
                <p class="section-subtitle">
                  Đội ngũ tận tâm, chuyên nghiệp, chỉn chu trong từng dịch vụ làm đẹp.
                </p>
              </div>
              <div class="team-info__controls">
                <button type="button" class="btn-circle-nav" data-action="prev" aria-label="Thành viên trước">
                  <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
                </button>
                <button type="button" class="btn-circle-nav btn-circle-nav--flip" data-action="next"
                  aria-label="Thành viên tiếp theo">
                  <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
                </button>
              </div>
            </div>
          </div>

          <div class="col-lg-9">
            <div class="team-slider-outer" data-reveal="right">
              <button type="button" class="btn-circle-nav team-nav-prev" data-action="prev"
                aria-label="Thành viên trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>

              <div class="team-slider-viewport">
                <div class="slider-edge-fade-left" aria-hidden="true"></div>
                <div class="slider-edge-fade-right" aria-hidden="true"></div>

                <div class="row g-3 align-items-center" id="teamGrid">
                  <div class="col-md-3">
                    <div class="team-pill-card" data-team-idx="0">
                      <img src="/public/assets/images/intro-team-1.png" alt="Chuyên viên tạo kiểu tóc Hanna" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="team-pill-card is-active" data-team-idx="1">
                      <img src="/public/assets/images/intro-team-2.png" alt="Chuyên viên chăm sóc sắc đẹp Hanna" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="team-pill-card" data-team-idx="2">
                      <img src="/public/assets/images/intro-team-3.png" alt="Chuyên viên thiết kế nail Hanna" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="team-pill-card" data-team-idx="3">
                      <img src="/public/assets/images/intro-team-4.png" alt="Chuyên viên gội đầu dưỡng sinh Hanna" />
                    </div>
                  </div>
                </div>
              </div>

              <button type="button" class="btn-circle-nav btn-circle-nav--flip team-nav-next" data-action="next"
                aria-label="Thành viên tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ======================================================================
       FOOTER (Shared component loaded from footer.html)
       ====================================================================== -->
  <div id="footer-include" data-include="/views/layouts/footer.html" data-selector="footer"></div>

  <!-- jQuery 3.7.1 -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Main Interactions & Partials Loader (jQuery) -->
  <script src="/public/js/main.js"></script>
</body>

</html>