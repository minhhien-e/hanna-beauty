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
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Header - Hanna Hair &amp; Nail</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="/public/css/style.css" />
</head>

<body>
  <header class="hanna-header sticky-top" id="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Điều hướng chính">
      <div class="container hanna-container">
        <!-- Brand Logo -->
        <a class="navbar-brand p-0 m-0 hanna-logo" href="/views/home/index.php#hero" aria-label="Hanna Hair &amp; Nail Trang chủ">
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
              <a class="nav-link active" aria-current="page" data-nav="home" href="/views/home/index.php">Trang chủ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-nav="introduce" href="/views/introduce.php">Giới thiệu</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" data-nav="services" href="/views/home/index.php#dich-vu-noi-bat"
                id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span>Dịch vụ</span>
                <img class="nav-chevron" src="/public/assets/icons/chevron-down.svg" alt="" width="18" height="9" />
              </a>
              <ul class="dropdown-menu hanna-dropdown-menu" aria-labelledby="servicesDropdown">
                <li><a class="dropdown-item" href="/views/home/index.php#dich-vu-noi-bat">Dịch vụ nổi bật</a></li>
                <li><a class="dropdown-item" href="/views/home/index.php#bang-gia">Bảng giá dịch vụ</a></li>
                <li>
                  <hr class="dropdown-divider opacity-25" />
                </li>
                <?php foreach ($categories as $category): ?>
                  <li><a class="dropdown-item" href="/views/service/services.php?id=<?= $category['id'] ?>">
                      <?= $category['name'] ?>
                    </a></li>
                <?php endforeach; ?>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-nav="news" href="/views/home/index.php#tin-tuc">Tin tức</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-nav="contact" href="/views/home/index.php#dat-lich">Liên hệ</a>
            </li>
          </ul>

          <!-- Booking & Hotline Pill -->
          <div class="header-hotline-pill">
            <a class="header-book-btn" href="/views/home/index.php#dat-lich">
              <img src="/public/assets/icons/phone.svg" alt="" width="24" height="24" />
              <span>Đặt lịch</span>
            </a>
            <a class="header-phone-link" href="tel:0333557755">033.355.7755</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>