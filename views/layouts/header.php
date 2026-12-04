<?php $categories = $categories ?? []; ?>
<header class="hanna-header sticky-top" id="site-header">
  <nav class="navbar navbar-expand-lg" aria-label="Điều hướng chính">
    <div class="container hanna-container">
      <!-- Brand Logo -->
      <a class="navbar-brand p-0 m-0 hanna-logo" href="/#hero" aria-label="Hanna Hair &amp; Nail Trang chủ">
        <img src="/public/assets/images/logo-hanna.png" alt="Logo Hanna Hair &amp; Nail" />
      </a>

      <!-- Mobile Toggle -->
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#hannaNavbar" aria-controls="hannaNavbar" aria-expanded="false" aria-label="Mở menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Nav Links & CTA -->
      <div class="collapse navbar-collapse" id="hannaNavbar">
        <ul class="navbar-nav mx-auto align-items-lg-center hanna-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" data-nav="home" href="/">Trang chủ</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-nav="introduce" href="/introduce">Giới thiệu</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-nav="services" href="/#dich-vu-noi-bat"
              id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span>Dịch vụ</span>
              <img class="nav-chevron" src="/public/assets/icons/chevron-down.svg" alt="" width="18" height="9" />
            </a>
            <ul class="dropdown-menu hanna-dropdown-menu" aria-labelledby="servicesDropdown">
              <li><a class="dropdown-item" href="/#dich-vu-noi-bat">Dịch vụ nổi bật</a></li>
              <li><a class="dropdown-item" href="/#bang-gia">Bảng giá dịch vụ</a></li>
              <li>
                <hr class="dropdown-divider opacity-25" />
              </li>
              <?php foreach ($categories as $category): ?>
                <li>
                  <a class="dropdown-item" href="/service?id=<?= (int) $category['id'] ?>">
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-nav="news" href="/#tin-tuc">Tin tức</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-nav="contact" href="/#dat-lich">Liên hệ</a>
          </li>
        </ul>

        <!-- Booking & Hotline Pill -->
        <div class="header-hotline-pill">
          <a class="header-book-btn" href="/#dat-lich">
            <img src="/public/assets/icons/phone.svg" alt="" width="24" height="24" />
            <span>Đặt lịch</span>
          </a>
          <a class="header-phone-link" href="tel:0333557755">033.355.7755</a>
        </div>
      </div>
    </div>
  </nav>
</header>
